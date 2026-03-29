# Laravel Lesson レビュー②

## Todo編集機能

### @method('PUT')を記述した行に何が出力されているか
@methodは疑似的にフォームを送信するためのディレクティブ。出力されているのは
<input type="hidden" name="_method" value="PUT">

### findメソッドの引数に指定しているIDは何のIDか
todosテーブルに格納されたレコードのid(番号)をルートパラメータで指定している

### findメソッドで実行しているSQLは何か
SELECT * FROM todos WHERE id={id}

### findメソッドで取得できる値は何か
findメソッドは検索して取得した値をインスタンス化して返すため、インスタンス化された値を取得できる

### saveメソッドは何を基準にINSERTとUPDATEを切り替えているのか
内部フラグのexitsフラグを使用して、モデルインスタンスがデータベースに既に存在するか否かで判断して切り替えている

## Todo論理削除

### traitとclassの違いとは
traitはクラスにプロパティやメソッドを追加する機能のことで、クラスとの違いはインスタンス化ができない点

### traitを使用するメリットとは
traitを使うことで、複数のクラスで共通する機能をまとめられるなどコードの再利用性が高まる点など

## その他

### TodoControllerクラスのコンストラクタはどのタイミングで実行されるか
indexやcreateなどのメソッドが呼ばれる直前に実行されている

### RequestクラスからFormRequestクラスに変更した理由
実装したい機能のバリデーションを行うクラスのもととなるのがFormRequestクラスのため

### $errorsのhasメソッドの引数・返り値は何か
引数は入力欄のname属性で引数が判定結果をbool値のtrueかfalseで返している

### $errorsのfirstメソッドの引数・返り値は何か
引数は入力欄のname属性で引数が判定結果をstringではじめに発生したエラーメッセージを返している

### フレームワークとは何か
アプリ開発などで、頻繁に必要とされる基本的な機能をまとめた枠組みのようなもの

### MVCはどういったアーキテクチャか
Webアプリケーション等の処理を「Model（データ・論理）」「View（画面表示）」「Controller（制御）」の3つの役割に分割する設計手法である。保守性やコードの再利用性が上がる

### ORMとは何か、またLaravelが使用しているORMは何か
ORMとは概念の一つで、プログラミング言語のClassとデータベースのテーブルをマッピング（関連付け）することでSQLを直接操作することなくデータベースとマッピングされたClassのメソッドを用いることでDBとやり取りを行うことができます
Laravelが使用していのはEloquent ORM

### composer.json, composer.lockとは何か
composer.jsonはcomposer installを実行した際に、記述されたパッケージと依存パッケージをインストールする。composer.lockはcomposer.jsonを参照してインストールを行い、インストール情報を自身に記録する。
composer.lockファイルがある状態でcomposer installを実行すると.lockのほうを参照してインストールを行う

### composerでインストールしたパッケージ（ライブラリ）はどのディレクトリに格納されるのか
vendor/
vendorディレクトリ
