<?php
require_once __DIR__.'/common.php';

// 回答一覧の見出しを作成する
$expectedHeader = array_merge(
    ['日時', '名前', 'メール'],
    array_keys($questions),
    ['自由記述1', '自由記述2']
);

// MySQLから回答を取得する
try {

    require_once __DIR__ . '/db.php';

    // 30問のカラム名を作成する
    $questionColumns = [];

    for ($i = 1; $i <= 30; $i++) {
        $questionColumns[] = 'q' . $i;
    }

    // 取得するカラムをまとめる
    $columns = array_merge(
        ['created_at', 'name', 'email'],
        $questionColumns,
        ['comment1', 'comment2']
    );

    // SELECT文を作成する
    $sql = 'SELECT '
        . implode(', ', $columns)
        . ' FROM responses ORDER BY id ASC';

    // SQLを実行する
    $stmt = $pdo->query($sql);

    // 取得したデータを配列にする
    $rows = $stmt->fetchAll(PDO::FETCH_NUM);

} catch (Throwable $e) {

    error_log($e->getMessage());
    http_response_code(500);
    exit('回答の取得に失敗しました。');

}


$ids=array_keys($questions);
$averages=[];
foreach($groups as $group=>$label) {
 $sum=0;$valid=0;
 foreach($rows as $row) {
  foreach($ids as $i=>$id) {
   if ($id[0]!==$group) continue;
   $v=$row[$i+3];
   if (in_array($v,['1','2','3','4','5'],true)) {$sum+=(int)$v;$valid++;}
  }
 }
 $averages[$group]=['score'=>$valid? $sum/$valid:null,'n'=>$valid];
}
page_start('いきかた 組織診断｜集計'); ?>
<h1>組織診断｜6領域の集計結果</h1>
<p class="muted">回答件数：<?= count($rows) ?> 件 ／ グラフは1〜5点で表示。該当なし・判断できないは平均から除外。各領域は4設問の有効回答の単純平均です。</p>
<p class="notice">ログイン制御がなく、個人別回答も表示するため、実データを扱ったりネット公開したりしないでください。</p>
<section class="card"><h2>主要6領域：平均スコア</h2>
<?php if (!$rows): ?><p>まだ回答データがありません。</p><?php else: ?>
<?php foreach($groups as $letter=>$label): $s=$averages[$letter]; $avg=$s['score']; ?>
<div class="chartrow">
 <div class="label"><?= h($label) ?></div>
 <div class="track" role="img" aria-label="<?= h($label) ?> 平均 <?= $avg===null?'算出不可':number_format($avg,2) ?> 点"><div class="bar" style="width:<?= $avg===null?'0':number_format(100*$avg/5,2,'.','') ?>%"></div></div>
 <div class="score"><?= $avg===null?'—':number_format($avg,2) ?></div>
 <div class="n">有効<?= $s['n'] ?>件</div>
</div>
<?php endforeach; ?>
<p class="muted">棒の長さは5点満点を100%として表示しています。試験用の記述統計であり、外部基準に基づく良否判定ではありません。</p>
<?php endif; ?></section>
<section class="card"><h2>回答一覧（30問＋自由記述）</h2>
<div class="tablewrap"><table><thead><tr><?php foreach($expectedHeader as $col): ?><th><?= h($col) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><?php foreach($row as $j=>$cell): ?><td<?= $j>=count($row)-2?' class="comment"':'' ?>><?= h($cell) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table></div></section>
<div class="actions"><a class="btn" href="input.php">回答画面へ</a></div>
<?php page_end(); ?>
