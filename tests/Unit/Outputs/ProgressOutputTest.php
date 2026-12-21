<?php

namespace PHP_Parallel_Lint\PhpParallelLint\Tests\Unit\Outputs;

use PHP_Parallel_Lint\PhpParallelLint\ErrorFormatter;
use PHP_Parallel_Lint\PhpParallelLint\Outputs\ProgressOutput;
use PHP_Parallel_Lint\PhpParallelLint\Result;
use PHP_Parallel_Lint\PhpParallelLint\Tests\Helpers\TestWriter;
use PHP_Parallel_Lint\PhpParallelLint\Tests\UnitTestCase;

class ProgressOutputTest extends UnitTestCase
{
    public function testWritesOnlyProgress()
    {
        $writer = new TestWriter();
        $output = new ProgressOutput($writer);

        $output->writeHeader(80100, 10);
        $output->setTotalFileCount(4);
        $output->ok();
        $output->skip();
        $output->error();
        $output->fail();
        $output->writeResult(new Result(array(), array(), array(), 0), new ErrorFormatter(), false);

        $expected = '.SX-' . str_repeat(' ', 56) . ' 4/4 (100%)' . PHP_EOL;
        $this->assertSame($expected, $writer->getLogs());
    }

    public function testWrapsLines()
    {
        $writer = new TestWriter();
        $output = new ProgressOutput($writer);
        $output->filesPerLine = 2;

        $output->setTotalFileCount(3);
        $output->ok();
        $output->ok();
        $output->ok();
        $output->writeResult(new Result(array(), array(), array(), 0), new ErrorFormatter(), false);

        $expected = '.. 2/3 ( 66%)' . PHP_EOL . '.  3/3 (100%)' . PHP_EOL;
        $this->assertSame($expected, $writer->getLogs());
    }

    public function testNoOutputWhenProgressDisabled()
    {
        $writer = new TestWriter();
        $output = new ProgressOutput($writer);
        $output->showProgress = false;

        $output->setTotalFileCount(1);
        $output->ok();
        $output->writeResult(new Result(array(), array(), array(), 0), new ErrorFormatter(), false);

        $this->assertSame('', $writer->getLogs());
    }
}
