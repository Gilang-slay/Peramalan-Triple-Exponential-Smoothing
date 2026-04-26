<?php

namespace App\Services;

class TripleExponentialSmoothingService
{
    protected $data = [];
    protected $alpha;
    protected $beta;
    protected $gamma;
    protected $seasonLength = 12; // 12 months for monthly data

    public function __construct($data = [], $alpha = 0.2, $beta = 0.1, $gamma = 0.1)
    {
        $this->data = array_values($data);
        $this->alpha = $alpha;
        $this->beta = $beta;
        $this->gamma = $gamma;
    }

    /**
     * Fit the model and generate forecast
     */
    public function forecast($periods = 12)
    {
        if (count($this->data) < $this->seasonLength * 2) {
            throw new \Exception('Insufficient data for seasonal initialization. Need at least ' . ($this->seasonLength * 2) . ' data points.');
        }

        // Initialize components
        $level = $this->initializeLevel();
        $trend = $this->initializeTrend();
        $seasonalIndices = $this->initializeSeasonalIndices();

        // Store fitted values and components for each period
        $fittedValues = [];
        $levels = [$level];
        $trends = [$trend];
        $seasonals = $seasonalIndices;

        // Fit the model on historical data
        for ($t = 0; $t < count($this->data); $t++) {
            $y = $this->data[$t];

            // Get seasonal index for current period
            $seasonIndex = $t % $this->seasonLength;
            $S_t = isset($seasonals[$seasonIndex]) ? $seasonals[$seasonIndex] : 1;

            // Deseasonalize the observation
            $deseasonalized = $y / $S_t;

            // Update level
            $newLevel = $this->alpha * $deseasonalized + (1 - $this->alpha) * ($level + $trend);

            // Update trend
            $newTrend = $this->beta * ($newLevel - $level) + (1 - $this->beta) * $trend;

            // Update seasonal component (Formula f)
            $seasonals[$seasonIndex] = $this->gamma * ($y / $newLevel) + (1 - $this->gamma) * $seasonals[$seasonIndex];

            // Fitted value (Formula g)
            // $fitted = ($newLevel + $newTrend) * $S_t;
            $fitted = ($level + $trend) * $S_t;
            $fittedValues[] = $fitted;

            // Store for next iteration
            $level = $newLevel;
            $trend = $newTrend;
            $levels[] = $level;
            $trends[] = $trend;
        }

        // Generate forecast
        $forecast = [];
        $forecastValues = [];
        $currentLevel = $level;
        $currentTrend = $trend;

        // Calculate standard error once (used for all forecast periods)
        $stdError = $this->calculateStandardError($fittedValues, $this->data);
        $z = 1.96; // 95% confidence interval

        for ($h = 1; $h <= $periods; $h++) {
            $seasonIndex = (count($this->data) + $h - 1) % $this->seasonLength;
            $S_h = $seasonals[$seasonIndex] ?? 1;

            // Forecast
            $yHat = ($currentLevel + $h * $currentTrend) * $S_h;
            $forecastValues[] = max(0, $yHat); // Ensure non-negative forecast

            // Confidence interval with horizon adjustment
            $margin = $z * $stdError * sqrt($h);

            $forecast[] = [
                'period' => $h,
                'forecast' => max(0, $yHat),
                'lower_bound' => max(0, $yHat - $margin),
                'upper_bound' => max(0, $yHat + $margin)
            ];
        }

        return [
            'forecast' => $forecast,
            'fitted_values' => $fittedValues,
            'seasonal_indices' => $seasonals,
            'final_level' => $level,
            'final_trend' => $trend,
            'forecast_values' => $forecastValues,
            'historical_data' => $this->data
        ];
    }

    /**
     * Initialize level (average of first season)
     */
    protected function initializeLevel()
    {
        $sum = 0;
        for ($i = 0; $i < $this->seasonLength && $i < count($this->data); $i++) {
            $sum += $this->data[$i];
        }
        return $sum / $this->seasonLength;
    }

    /**
     * Initialize trend (Formula b)
     * T₀ = (1/k) · [(Y_{k+1}-Y₁)/k + (Y_{k+2}-Y₂)/k + ... + (Y_{2k}-Y_k)/k]
     */
    protected function initializeTrend()
    {
        $k = $this->seasonLength;

        // Hitung rata-rata musim pertama
        $sum1 = 0;
        for ($i = 0; $i < $k; $i++) {
            $sum1 += $this->data[$i];
        }
        $avg1 = $sum1 / $k;

        // Hitung rata-rata musim kedua
        $sum2 = 0;
        for ($i = $k; $i < 2 * $k; $i++) {
            $sum2 += $this->data[$i];
        }
        $avg2 = $sum2 / $k;

        // T0 = (Average Year 2 - Average Year 1) / k
        return ($avg2 - $avg1) / $k;

        // $sum = 0;

        // // Calculate sum of differences: (Y_{k+i} - Y_i) for i=1 to k
        // for ($i = 0; $i < $this->seasonLength && ($i + $this->seasonLength) < count($this->data); $i++) {
        //     $sum += $this->data[$i + $this->seasonLength] - $this->data[$i];
        // }

        // // T₀ = (1/k²) · Σ(Y_{k+i} - Y_i)
        // return $sum / ($this->seasonLength * $this->seasonLength);
    }

    /**
     * Initialize seasonal indices (Formula c: S₀ = Yₜ/L₁)
     */
    protected function initializeSeasonalIndices()
    {
        $seasonalIndices = array_fill(0, $this->seasonLength, 1);
        $L = $this->initializeLevel();  // Get initialized level (L₁)

        // For first season: S_t = Y_t / L₁
        for ($i = 0; $i < $this->seasonLength && $i < count($this->data); $i++) {
            $seasonalIndices[$i] = $L > 0 ? $this->data[$i] / $L : 1;
        }

        return $seasonalIndices;
    }

    /**
     * Calculate standard error for confidence bounds
     */
    protected function calculateStandardError($fittedValues, $historicalData)
    {
        if (empty($fittedValues) || empty($historicalData) || count($fittedValues) !== count($historicalData)) {
            return 0;
        }

        $sumSquaredError = 0;
        for ($i = 0; $i < count($historicalData); $i++) {
            $error = $historicalData[$i] - $fittedValues[$i];
            $sumSquaredError += $error * $error;
        }

        $mse = $sumSquaredError / count($historicalData);
        return sqrt($mse);
    }

    /**
     * Calculate MAPE (Mean Absolute Percentage Error)
     */
    public function calculateMAPE($historicalData, $fittedValues)
    {
        if (empty($historicalData) || empty($fittedValues) || count($historicalData) !== count($fittedValues)) {
            return 0;
        }

        $sumAPE = 0;
        $count = 0;

        for ($i = 0; $i < count($historicalData); $i++) {
            $actual = $historicalData[$i];
            $fitted = $fittedValues[$i];

            // Avoid division by zero and invalid data
            if ($actual != 0) {
                $ape = abs(($actual - $fitted) / $actual) * 100;
                $sumAPE += $ape;
                $count++;
            }
        }

        return $count > 0 ? $sumAPE / $count : 0;
    }

    /**
     * Get model accuracy metrics - MAPE only
     */
    public function getAccuracyMetrics($historicalData, $fittedValues)
    {
        if (empty($historicalData) || empty($fittedValues)) {
            return [
                'mape' => 0
            ];
        }

        $mape = $this->calculateMAPE($historicalData, $fittedValues);

        return [
            'mape' => round($mape, 2)
        ];
    }

    /**
     * Set parameters
     */
    public function setParameters($alpha, $beta, $gamma)
    {
        $this->alpha = max(0, min(1, $alpha));
        $this->beta = max(0, min(1, $beta));
        $this->gamma = max(0, min(1, $gamma));
    }

    /**
     * Get current parameters
     */
    public function getParameters()
    {
        return [
            'alpha' => $this->alpha,
            'beta' => $this->beta,
            'gamma' => $this->gamma,
            'season_length' => $this->seasonLength
        ];
    }
}
