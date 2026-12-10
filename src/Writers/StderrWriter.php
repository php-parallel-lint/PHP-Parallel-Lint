<?php

namespace PHP_Parallel_Lint\PhpParallelLint\Writers;

class StderrWriter implements WriterInterface
{
    /**
     * @param string $string
     */
    public function write($string)
    {
        fwrite(STDERR, $string);
    }
}
