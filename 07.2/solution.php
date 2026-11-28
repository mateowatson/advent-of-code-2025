<?php

// 2646 too low
// 3200 too low

$input_path = __DIR__ . '/test-input.txt';

$input = file_get_contents($input_path);

$grid = explode("\n", $input);
$grid = array_map(fn($item) => str_split($item), $grid);

$has_started = false;

$times_beam_split = 0;
$possible_paths = 0;

for($ri = 0; $ri < count($grid); $ri++) {
    $r = $grid[$ri];
    for($ci = 0; $ci < count($r); $ci++) {
        $c = $grid[$ri][$ci];

        $top = null;
        $bottom = null;
        $left = null;
        $right = null;
        $current = $c;

        if($ri !== 0)
            $top = $grid[$ri-1][$ci];
        if($ri !== count($grid) - 1)
            $bottom = $grid[$ri+1][$ci];
        if($ci !== 0)
            $left = $grid[$ri][$ci-1];
        if($ci !== count($r) - 1)
            $right = $grid[$ri][$ci+1];

        if($c === 'S') {
            $has_started = true;

            $bottom = '|';
        } else if($has_started && $c === '.') {
            if($top === '|') {
                $current = '|';
            }
        } else if($has_started && $c === '^') {
            if($top === '|') {
                $times_beam_split++;
                // $prev_row = $grid[$ri-1];
                // foreach($prev_row as $pci => $pc) {
                //     if($pc === '^' && $grid[$ri-2][$pci] === '|') {
                //         $possible_paths += 1;
                //     }
                // }
                // if($ri > 2) {
                //     $possible_paths += 1;
                // }
                // $possible_paths += 2;
                if($ri === 2) {
                    $possible_paths += 2;
                } else {
                    $possible_paths += 1;
                }
                if($left === '.') {
                    $left = '|';
                }
                if($right === '.') {
                    $right = '|';
                }
            }
        }


        if($ri !== 0)
            $grid[$ri-1][$ci] = $top;
        if($ri !== count($grid) - 1)
            $grid[$ri+1][$ci] = $bottom;
        if($ci !== 0)
            $grid[$ri][$ci-1] = $left;
        if($ci !== count($r) - 1)
            $grid[$ri][$ci+1] = $right;
        $grid[$ri][$ci] = $current;

        // if second to last
        // if($ri === count($grid) - 2 && $ci === count($r) - 2) {
        //     $num_lines = 0;
        //     $num_active_splitters = 0;
        //     foreach($grid[$ri] as $idx => $val) {
        //         if($val === '^' && $grid[$ri-1][$idx] === '|') {
        //             $num_active_splitters++;
        //         }
        //         if($val === '|' && ($grid[$ri][$idx+1] === '^' || $grid[$ri][$idx-1] === '^')) {
        //             $num_lines++;
        //         }
        //     }
        //     $possible_paths = $num_lines*$num_active_splitters;
        // }
    }
}



echo implode("\n", array_map(fn($rows) => implode('', $rows), $grid));
echo "\n";
echo "Times beam split: ".$times_beam_split;
echo "\n";
echo "Possible paths: ".$possible_paths;