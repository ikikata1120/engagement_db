<?php
require_once __DIR__.'/common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: input.php'); exit; }
$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$comment1 = trim((string)($_POST['comment1'] ?? ''));
$comment2 = trim((string)($_POST['comment2'] ?? ''));
if ($name==='' || strlen($name)>240 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>120 || strlen($comment1)>2000 || strlen($comment2)>2000) {
 http_response_code(400); exit('基本情報または自由記述が不正です。');
}
$answers = [];
foreach ($questions as $id=>$q) {
 $value = (string)($_POST[$id] ?? '');
 if (!in_array($value, ['1','2','3','4','5','NA'], true)) {http_response_code(400);exit('未回答または不正な設問があります：'.h($id));}
 $answers[]=$value;
}
// MySQLに回答を保存する
try {

    require_once __DIR__ . '/db.php';

    // 30問のカラム名を作成する
    $questionColumns = [];

    for ($i = 1; $i <= 30; $i++) {
        $questionColumns[] = 'q' . $i;
    }

    // 保存先のカラム名をまとめる
    $columns = array_merge(
        ['created_at', 'name', 'email'],
        $questionColumns,
        ['comment1', 'comment2']
    );

    // 保存するデータをまとめる
    $params = array_merge(
        [date('Y-m-d H:i:s'), $name, $email],
        $answers,
        [$comment1, $comment2]
    );

    // INSERT文を準備する
    $placeholders = array_fill(0, count($columns), '?');

    $sql = 'INSERT INTO responses ('
        . implode(', ', $columns)
        . ') VALUES ('
        . implode(', ', $placeholders)
        . ')';

    // SQLを実行する
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

} catch (Throwable $e) {

    error_log($e->getMessage());
    http_response_code(500);
    exit('保存に失敗しました。');

}
page_start('回答完了'); ?>
<section class="card"><h1>回答を保存しました</h1><p>30問の回答をデータベースに保存しました。</p><div class="actions"><a class="btn" href="read.php">グラフ・集計を見る</a><a class="btn secondary" href="input.php">別のテスト回答を入力</a></div></section>
<?php page_end(); ?>
