<?php

// 1 先排除在隨機選
$result = collect([0, 1, 2, 3, 4, 5])
    ->reject(fn ($value) => $value === 0)
    ->random();


// 2 過濾掉剩下符合的在隨機選
$result = collect([0, 1, 2, 3, 4, 5])
    ->filter(fn ($value) => $value !== 0)
    ->random();