<?php

namespace App\Charts;

use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class SelfEvaluation extends Chart
{
    /**
     * Initializes the chart.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->labels(['January', 'February', 'March']);
        $this->dataset('Sales', 'line', [100, 200, 300]);
        $this->options([
            'title' => [
                'display' => true,
                'text' => 'Sales by month'
            ]
        ]);
    }
}
