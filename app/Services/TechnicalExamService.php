<?php

namespace App\Services;

class TechnicalExamService
{
    public function shortestWord(string $string): string
    {
        $words = explode(' ', $string);
        $minLength = min(array_map('strlen', $words));
        $shortestWords = array_filter($words, fn($w) => strlen($w) === $minLength);

        $wordList = implode(', ', $shortestWords);

        return "$minLength – BECAUSE THE SHORTEST WORD IS \"$wordList\"";
    }

    public function countIslands(string $gridInput): int
    {
        $rows = preg_split('/\r\n|\r|\n/', trim($gridInput));

        $grid = array_map(function($row) {
            $row = trim($row);
            if (strpos($row, ' ') !== false) {
                return array_map('intval', preg_split('/\s+/', $row));
            } else {
                return array_map('intval', str_split($row));
            }
        }, $rows);

        $rowsCount = count($grid);
        $colsCount = count($grid[0]);
        $count = 0;

        $dfs = function (&$grid, $i, $j) use (&$dfs, $rowsCount, $colsCount) {
            if ($i < 0 || $j < 0 || $i >= $rowsCount || $j >= $colsCount || $grid[$i][$j] !== 1) return;
            $grid[$i][$j] = -1; 

            $dfs($grid, $i+1, $j);
            $dfs($grid, $i-1, $j);
            $dfs($grid, $i, $j+1);
            $dfs($grid, $i, $j-1);
        };

        for ($i = 0; $i < $rowsCount; $i++) {
            for ($j = 0; $j < $colsCount; $j++) {
                if ($grid[$i][$j] === 1) {
                    $count++;
                    $dfs($grid, $i, $j);
                }
            }
        }

        return $count;
    }

}
