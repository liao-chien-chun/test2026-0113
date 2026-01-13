<?php 

// 給你一個整數陣列 $jobs ，其中 $jobs[i] 是完成第 i 項任務所需要的工時。
// 請你將這些工作分配給 k 位工程師，所有工作都應該分配給工程師，且每項任務只能分配給一位工程師。
// 請你設計一套程式，妥善分配工程師的工時，這隻程式需要輸出分配中盡可能最小的工作時間 。

// 例如：
// Input: jobs = [3,3,2], k = 3
// Output: 3
// 分配給 3 位工程師，所以最佳工作時間是 3 。

// Input：jobs = [1,7,4,2,8], k = 2
// Output：11

// 工程師A： 1 + 2 + 8 = 11
// 工程師B：4 + 7 = 11
// 所以最佳工作時間是 11 。

// 把所有工作分給 k 個工程師後，讓最累的那個人的工時盡可能小

/**
 * 解題概述：
 *
 * 這題的目標是：將所有工作分配給 k 位工程師，
 * 並讓「最累的那位工程師的工作時間」盡可能小。
 *
 * 解題分為兩個部分：
 *
 * 1. Binary Search（找答案）
 *    - 最小可能值：至少要能完成最耗時的那個工作
 *    - 最大可能值：最差情況，一個人做完全部工作
 *    - 透過 binary search 不斷嘗試一個工時上限
 *
 * 2. DFS + Backtracking（驗證答案）
 *    - 在給定工時上限下，嘗試把所有工作分配給工程師
 *    - 一個工作一個工作分配，嘗試不同工程師
 *    - 如果某條分配路線失敗，就回溯重試其他可能
 *
 * 如果能在該上限內完成分配，代表此上限可行，嘗試更小的值；
 * 否則代表上限太小，需要放寬。
 */

/**
 * 主函式：
* 使用 Binary Search 找出「最小可行的最大工時」
*
* @param array $jobs 每個工作所需的工時
* @param int   $k    工程師人數
* @return int        最小的最大工時
*/
function assigningJobsSimple(array $jobs, int $k): int
{
    // 將工作由大到小排序
    // 優先分配耗時大的工作，較快失敗、減少嘗試次數
    rsort($jobs);

    // 至少要能完成最耗時的那個工作
    $left = max($jobs);

    // 最差情況：一個人完成所有工作
    $right = array_sum($jobs);

    // Binary Search
    while ($left < $right) {

        // 嘗試的「最大工時上限」
        $mid = intdiv($left + $right, 2);

        // 檢查在此工時上限下，能否完成所有工作分配
        if (canFinish($jobs, $k, $mid)) {
            // 如果可以，代表這個上限是可行的
            // 嘗試再縮小上限
            $right = $mid;
        } else {
            // 如果不行，代表上限太小
            // 必須放寬限制
            $left = $mid + 1;
        }
    }

    // left == right 時，即為最小可行解
    return $left;
}

/**
 * 檢查是否能在指定工時上限內完成分配
*
* @param array $jobs   工作清單
* @param int   $k      工程師人數
* @param int   $limit  每位工程師可承受的最大工時
* @return bool
*/
function canFinish(array $jobs, int $k, int $limit): bool
{
    // 初始化每位工程師目前的工時為 0
    $workers = array_fill(0, $k, 0);

    // 使用 DFS + Backtracking 嘗試分配所有工作
    return dfs($jobs, 0, $workers, $limit);
}

/**
 * DFS（深度優先搜尋）實際負責嘗試分配工作的遞迴函式
*
* @param array $jobs     工作清單
* @param int   $idx      目前要分配第幾個工作
* @param array &$workers 每位工程師目前累積的工時（使用 reference 方便回溯）
* @param int   $limit    工時上限
* @return bool
*/
function dfs(array $jobs, int $idx, array &$workers, int $limit): bool
{
    // 如果所有工作都已成功分配，代表這條路可行
    if ($idx === count($jobs)) {
        return true;
    }

    // 嘗試將第 idx 個工作分配給每一位工程師
    for ($i = 0; $i < count($workers); $i++) {

        // 如果這位工程師加上這個工作後不超過上限，才嘗試
        if ($workers[$i] + $jobs[$idx] <= $limit) {

            // 指派工作給工程師 i
            $workers[$i] += $jobs[$idx];

            // 遞迴嘗試分配下一個工作
            if (dfs($jobs, $idx + 1, $workers, $limit)) {
                return true;
            }

            // 回溯（Backtracking）：
            // 如果後續分配失敗，撤銷這次指派，嘗試其他可能
            $workers[$i] -= $jobs[$idx];
        }
    }

    // 所有工程師都嘗試過仍無法分配，代表此上限不可行
    return false;
}


$jobs = [3,3,2];
$k = 3;

$tt = assigningJobsSimple($jobs, $k);
var_dump(value: $tt);

$jobs = [1,7,4,2,8];
$k = 2;

$tt = assigningJobsSimple($jobs, $k);
var_dump($tt);