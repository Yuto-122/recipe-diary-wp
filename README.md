# Recipe Diary (WordPress)

## 管理画面での管理対象（クライアント要望）

|管理対象|内容|
|:---|:---|
|**お知らせ**|サイトメンテナンス等のお知らせや定期的にイベントを開催しているので、イベント告知をしたい|
|**レシピ**|旬の食材を使った新しいレシピを自分たちでどんどん追加したい。完成写真も大きく載せたいし、季節に合わせてメイン画像を後から入れ替えることもある。|
|**レシピ詳細情報**| 材料や手順をスマホでキッチンで見ながら料理をしやすいように整理して載せたい。各項目を入力する場所がわかりやすい形式にしてほしい。|
|**レシピカテゴリー**|和食、和食、エスニックなど、その日の気分でレシピを探せるようにジャンル分けをして、探しやすくしたい。|
|**固定ページ（About）**|このサイトを立ち上げた想いや、大切にしているこだわりを伝えたい。今後、スタッフの紹介や写真なども自分たちで適宜更新できるようにしたい。|

### 可能であれば実装してほしい機能
|対象|内容|
|:---|:---|
|**トップページ**|メインビジュアルをフェードで切り替わるスライドショー(カルーセル)にしてほしい。スライドショーに使う画像は3枚固定で、スタッフが変更できるようにしたい。|

## テーマ構成

### テンプレートファイル構成

|ページ名|HTMLファイル名|テンプレートファイル名|備考|
|:---|:---|:---|:---|
|トップページ|index.html|front-page.php|固定ページ|
|Recipe Diary について|about.html|page-about.php|固定ページ|
|お知らせ|news.html|home.php|投稿|
|お知らせカテゴリーアーカイブ|news-category.html|archive.php|投稿|
|お知らせ詳細|news-detail.html|single.php|投稿|
|<u>**レシピ一覧**</u>|recipe-list.html|page-recipe.php（archive-recipe.php）|カスタム投稿|
|<u>**レシピカテゴリー**</u>|recipe-category.html|taxonomy-category.php|カスタム投稿|
|<u>**レシピ詳細**</u>|recipe-detail.html|single-recipe.php|カスタム投稿|
|お問い合わせ|contact.html|page-contact.php|固定ページ|
|プライバシーポリシー|privacy-policy.html|privacy-policy.php|固定ページ|
|404|404.html|404.php|固定ページ|

### テンプレートパーツ構成

|パーツ名|テンプレートパーツファイル名|備考|
|:---|:---|:---|
|共通ヘッダー|header.php|is_page('front-page') |
|共通フッター|footer.php||
`index.html`
|新着レシピ|parts-newRecipe.php|降順にしたい|
|お知らせ|parts-home.php|降順にしたい|
`about.html` `get_template_part()`
|Recipe Diaryとは||article残しでh2に、the_title()、要素にthe_content()|
|3つのこだわり|parts-3things.php|dl残しで中身をphp化|
|運営者|parts-operator.php|h2残しでthe_titile()|
`news.html`
|

### カテゴリー・タクソノミー設定案

#### お知らせ（標準の投稿）
- **タクソノミー名**: カテゴリー (`category`)

|カテゴリー名|スラッグ|備考|
|:---|:---|:---|
|お知らせ|news||
|重要|important||
|イベント|event||

#### レシピ（カスタム投稿タイプ）
- **投稿タイプスラッグ**: `recipe`
- **タクソノミー名**: レシピカテゴリー (`recipe_category`)

|カテゴリー名|スラッグ|備考|
|:---|:---|:---|
|和食|japanese||
|洋食|western||
|中華|chinese||
|エスニック|ethnic||
|デザート|Desert||

### ToDo
*   テンプレートファイル構成
*   テンプレートパーツ構成
*   クライアントが更新するところの検討
1.  本文、タイトル？
2.  カスタムフィールド？

*   導入プラグイン
*   初期設定