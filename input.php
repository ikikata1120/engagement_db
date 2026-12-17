<?php require_once __DIR__.'/common.php'; page_start('いきかた 組織診断｜回答'); ?>
<h1>いきかた｜組織診断（PHP課題版）</h1>
<p class="muted">30問（主要6領域×各4問＋補助6問）と任意の自由記述2問。</p>
<p class="notice">名前とメールアドレスはテスト用の架空の情報を入力してください。</p>
<form action="write.php" method="post">
<section class="card"><h2>基本情報</h2>
<label class="field">テスト用の名前<input type="text" name="name" maxlength="60" required placeholder="テスト太郎"></label>
<label class="field">テスト用メールアドレス<input type="email" name="email" maxlength="120" required placeholder="test@example.com"></label>
</section>
<?php $last=''; $count=0; foreach ($questions as $id=>$q):
  if ($q['area']!==$last):
    if ($last!==''): ?></section><?php endif; $last=$q['area']; $count++; ?>
    <section class="card"><p class="sectionnum"><?= $count ?> / 8</p><h2><?= h($last) ?></h2>
  <?php endif; ?>
    <div class="question"><div class="qtext"><?= h($id) ?>. <?= h($q['text']) ?></div><div class="choices">
    <?php foreach($choices as $score=>$label): ?><label><input type="radio" name="<?= h($id) ?>" value="<?= h($score) ?>" required> <?= h($label) ?></label><?php endforeach; ?>
    </div></div>
<?php endforeach; ?></section>
<section class="card"><h2>自由記述（任意）</h2>
<label class="field">今の仕事や職場で、自分が大切にしたいと思っていることは何ですか。また、それはどの程度実現できていますか。<textarea name="comment1" rows="3" maxlength="500"></textarea></label>
<label class="field">今の職場が、あなたにとってもっと自分の意思で働ける場所になるとしたら、何が変わるとよいと思いますか。<textarea name="comment2" rows="3" maxlength="500"></textarea></label>
</section><button type="submit">回答を保存する</button></form>
<p><a href="read.php">集計結果を見る</a></p>
<?php page_end(); ?>
