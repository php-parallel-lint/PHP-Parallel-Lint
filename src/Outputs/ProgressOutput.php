<?php

namespace PHP_Parallel_Lint\PhpParallelLint\Outputs;

use PHP_Parallel_Lint\PhpParallelLint\ErrorFormatter;
use PHP_Parallel_Lint\PhpParallelLint\Result;

class ProgressOutput extends TextOutput
{
    public function writeHeader($phpVersion, $parallelJobs, $hhvmVersion = null)
    {
    }

    public function writeResult(Result $result, ErrorFormatter $errorFormatter, $ignoreFails)
    {
        if ($this->showProgress) {
            $this->finishProgressLine();
        }
    }
}
