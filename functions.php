<?php
// カスタム投稿タイプ「レシピ」とカスタムタクソノミー「レシピカテゴリー」の登録
function register_custom_post_type()
{
    // 1.カスタムタクソノミーの登録

    $taxonomy_args = [
        'labels' => [
            'name' => "レシピカテゴリー", // 管理画面に表示する名前(複数形)
            'singular_name' => "レシピカテゴリー" // 管理画面に表示する名前(単数形)
        ],
        'hierarchical' => true, // 階層構造にするかどうか(bool値)
        'show_admin_column' => true, // 一覧画面に表示するかどうか(bool値)
        'show_in_rest' => true, //ブロックエディタで選択可能か(bool値)
    ];
    // register_taxonomy('カスタムタクソノミーの名称','カスタムタクソノミーを使用するオブジェクトタイプ','カスタムタクソノミーの設定')

    register_taxonomy('recipe_category', 'recipe', $taxonomy_args); // カスタムタクソノミーの登録

    // 2.カスタム投稿タイプの登録
$post_args = [
    'labels' => [
        'name' => 'レシピ',
        'singular_name' => 'レシピ',
        'add_new_item' => '投稿を追加',
        'not_found' => 'レシピが見つかりません'
    ],
    'public' => true, // 公開するかどうか(bool値)
    'has_archive' => true, // アーカイブを有効にするか(bool値)
    'menu_position' => 5, // 管理画面のメニューの表示位置(整数値)
    'menu_icon' => 'dashicon-food', // 管理画面のメニューのアイコンの種類
    'supports' => [ //編集画面で利用できる機能
    'title','editor','thumbnail'
    ],
    'taxonomies' =>['recipe_category'], //使うタクソノミーの種類(配列)
    'show_in_rest' => true, //ブロックエディタを使うかどうか
];

    // register_post_type('カスタム投稿タイプ名','カスタム投稿タイプの設定')
    register_post_type('recipe',$post_args);
}
// 3.関数の実行
add_action('init','register_custom_post_type');



// $taxonomy_argsの中身
// 'labels' = 管理画面の左のnav一覧
// 'hierarchical' = 階層構造にするかの有無(bool値で階層にするならtrue)
// 'show_admin_column' = 一覧画面に表示するかの有無(bool値で表示するならtrue)
// 'show_in_rest' = ブロックエディタで表示するかの有無(bool値で表示するならtrue)

// $post_argsの中身
// 'public' = 公開するかの有無(bool値で公開するならtrue)
// 'has_archive' = アーカイブ有効の有無(bool値で有効ならtrue)
// 'menu_position' = 管理画面の表示位置(整数型で)
// 'menu_icon' = 管理画面で使うメニューのアイコン


