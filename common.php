<?php
// 設問は設計台帳Ver.0.2から転記。正式な心理尺度として検証されていません。
$questions = [
    'A01' => ['area' => '自分の意思・価値観', 'text' => '私は、仕事をするうえで自分が大切にしたいことを考える機会がある。'],
    'A02' => ['area' => '自分の意思・価値観', 'text' => '私は、仕事の進め方について、自分の考えや意思を持つことができている。'],
    'A03' => ['area' => '自分の意思・価値観', 'text' => '私は、現在の働き方を自分なりに納得して選んでいると感じる。'],
    'A04' => ['area' => '自分の意思・価値観', 'text' => '私は、今後の働き方やキャリアについて、自分の希望を考えられている。'],
    'B01' => ['area' => '仕事の意味・組織との関係', 'text' => '私は、自分の仕事が誰にどのような価値を届けているかを説明できる。'],
    'B02' => ['area' => '仕事の意味・組織との関係', 'text' => '私は、会社や所属組織が何を実現しようとしているかを理解している。'],
    'B03' => ['area' => '仕事の意味・組織との関係', 'text' => '私は、会社の方向性と自分が大切にしたいことの共通点や違いを考える機会がある。'],
    'B04' => ['area' => '仕事の意味・組織との関係', 'text' => '私は、自分の仕事に、自分なりの意味や価値を感じている。'],
    'C01' => ['area' => '対話・心理的安全性', 'text' => '私は、仕事に関して疑問に思ったことを職場で質問できる。'],
    'C02' => ['area' => '対話・心理的安全性', 'text' => '私は、周囲と意見が違っても、考えを表明できる。'],
    'C03' => ['area' => '対話・心理的安全性', 'text' => '私の職場では、意見が違うときも、互いの理由を理解しようとする。'],
    'C04' => ['area' => '対話・心理的安全性', 'text' => '私は、困ったことや失敗を、必要な相手に相談できる。'],
    'D01' => ['area' => '上司の関わり・自律性支援', 'text' => '私の上司は、私の考えや希望を知ろうとしている。'],
    'D02' => ['area' => '上司の関わり・自律性支援', 'text' => '私は、担当する仕事について、必要な範囲で進め方を自分で決められる。'],
    'D03' => ['area' => '上司の関わり・自律性支援', 'text' => '私の上司は、必要なときに相談や支援ができる状態をつくっている。'],
    'D04' => ['area' => '上司の関わり・自律性支援', 'text' => '私の上司は、私の考えを聞いたうえで、会社・チームの事情も説明している。'],
    'E01' => ['area' => '多様性・相互尊重', 'text' => '私の職場では、経験や価値観が異なる人の意見も尊重される。'],
    'E02' => ['area' => '多様性・相互尊重', 'text' => '私の職場では、役職や年齢にかかわらず、良い提案が検討される。'],
    'E03' => ['area' => '多様性・相互尊重', 'text' => '私は、仕事の中で自分の強みや経験を活かす機会がある。'],
    'E04' => ['area' => '多様性・相互尊重', 'text' => '私の職場では、人による考え方の違いを、協働の工夫につなげている。'],
    'F01' => ['area' => '挑戦・行動・一貫性', 'text' => '私の職場では、従来のやり方を見直す提案が歓迎される。'],
    'F02' => ['area' => '挑戦・行動・一貫性', 'text' => '私の職場では、新しい挑戦の過程や学びが適切に扱われる。'],
    'F03' => ['area' => '挑戦・行動・一貫性', 'text' => '会社や上司が大切だと説明していることは、日々の判断や行動にも表れている。'],
    'F04' => ['area' => '挑戦・行動・一貫性', 'text' => '私は、自分やチームの気づきが、仕事の改善や新しい行動につながっていると感じる。'],
    'G01' => ['area' => '働く環境（補助指標）', 'text' => '今の業務量は、心身の健康を保ちながら働ける範囲にある。'],
    'G02' => ['area' => '働く環境（補助指標）', 'text' => '私は、必要な休息や私生活の時間を確保できている。'],
    'G03' => ['area' => '働く環境（補助指標）', 'text' => '私は、仕事に必要な情報・道具・協力を得られている。'],
    'H01' => ['area' => '全体状態（参考指標）', 'text' => '私は、今の仕事に取り組む意欲を感じている。'],
    'H02' => ['area' => '全体状態（参考指標）', 'text' => '私は、現在の職場で働くことに、全体として納得感がある。'],
    'H03' => ['area' => '全体状態（参考指標）', 'text' => '私は、今の職場で自分らしく力を発揮できていると感じる。'],
];
$groups = [
 'A'=>'自分の意思・価値観', 'B'=>'仕事の意味・組織との関係',
 'C'=>'対話・心理的安全性','D'=>'上司の関わり・自律性支援',
 'E'=>'多様性・相互尊重','F'=>'挑戦・行動・一貫性',
];
$choices = ['1'=>'まったくそう思わない', '2'=>'あまりそう思わない', '3'=>'どちらともいえない', '4'=>'ややそう思う', '5'=>'とてもそう思う', 'NA'=>'該当なし・判断できない'];
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function page_start($title) {
 echo '<!doctype html><html lang="ja"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).'</title>';
 echo '<style>
:root{font-family:system-ui,-apple-system,"Yu Gothic",sans-serif;color:#26353c;background:#f5f7f7}*{box-sizing:border-box}body{margin:0}main{max-width:950px;margin:28px auto;padding:0 16px 50px}h1{font-size:1.7rem;margin:0 0 10px}h2{font-size:1.1rem;margin:0 0 16px}.muted{color:#637279;font-size:14px;line-height:1.7}.notice{background:#fff4e0;border:1px solid #f1dfc1;padding:12px;border-radius:10px;line-height:1.7}.card{background:#fff;border:1px solid #dce4e6;border-radius:12px;padding:20px;margin:18px 0}.question{padding:15px 0;border-top:1px solid #e6eeee}.question:first-of-type{border:0} .qtext{font-weight:600;line-height:1.6}.choices{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin-top:9px}.choices label{border:1px solid #d9e1e3;padding:9px;border-radius:7px;font-size:13px;cursor:pointer}input[type=text],input[type=email],textarea{width:100%;padding:10px;border:1px solid #bdc9cc;border-radius:7px;font:inherit}label.field{display:block;margin:15px 0}label.field input{margin-top:5px}button,.btn{background:#16727c;color:white;padding:11px 17px;border:0;border-radius:8px;text-decoration:none;font:inherit;display:inline-block;cursor:pointer}.btn.secondary{color:#29434b;background:#e9f0f1}.actions{display:flex;gap:12px;flex-wrap:wrap;margin:18px 0}.chartrow{display:grid;grid-template-columns:minmax(190px,2fr) minmax(120px,4fr) 62px 70px;align-items:center;gap:10px;margin:14px 0}.track{background:#e9eeee;height:22px;border-radius:5px;overflow:hidden}.bar{background:#22818a;height:100%;border-radius:5px}.n{color:#647478;font-size:13px}.score{font-variant-numeric:tabular-nums;font-weight:700;text-align:right}.tablewrap{overflow-x:auto}table{border-collapse:collapse;width:100%;font-size:12px}th,td{padding:9px;border-bottom:1px solid #dfe6e7;text-align:left;white-space:nowrap}th{background:#edf3f3}td.comment{max-width:320px;white-space:pre-wrap;overflow-wrap:anywhere}.sectionnum{font-size:14px;color:#237983;font-weight:600}
@media(max-width:640px){.choices{grid-template-columns:1fr}.chartrow{grid-template-columns:1fr 56px;gap:5px}.chartrow .label{grid-column:1/-1}.chartrow .n{font-size:12px} .card{padding:15px}}
</style></head><body><main>';
}
function page_end(){echo '</main></body></html>';}
function safe_csv($s){$s=(string)$s;return preg_match('/^\s*[=+\-@]/u',$s) ? "'".$s : $s;}
