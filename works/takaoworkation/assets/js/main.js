'use strict';
{
    // preload 

    window.onload = function() {}
    
    setTimeout(function() {
        // const loading = document.getElementById('loading');
        // loading.classList.add('loaded');
        $('#loading').fadeOut('slow');
        // const container = document.querySelector('.container');
        // container.classList.add('open');
        const body = document.querySelector('.body-loading');
        body.classList.remove('body-loading');
        $('.slide').slick({
            slidesToShow: 2,
            slidesToScroll: 1,
            centerPadding: '4.5%',
            settings: 'unslick',
            responsive: [
                {
                  breakpoint: 768, // px以下のサイズに適用
                  settings: {
                  slidesToShow: 1,
                  },
                },
              ],
        });
        $('.slide').slick('setPosition');
    }, 3000)

    // hamburger menu js

    const hamburger = document.querySelector('.hamburger');
    const globalNav = document.querySelector('.globalNav');
    const navItem = document.querySelectorAll('globalNav__item a');
    console.log(navItem);

    hamburger.addEventListener('click', function() {
        this.classList.toggle('active');
        globalNav.classList.toggle('active');
    });

    navItem.forEach(function(item) {
        item.addEventListener('click', function(){
            hamburger.classList.remove('active');
            globalNav.classList.remove('active');
        });
    })

    // jQuery scroll animation fadeIn

    $(function() {
        let navPos = $('#pageNav').offset().top;
        
        $(window).on('load scroll', function(){
            // navの設定
            if ($(this).scrollTop() > navPos) {
                $('#pageNav').addClass('fixed');
            } else {
                $('#pageNav').removeClass('fixed');
            }

            //fadeIn animation
            let fadeInBottom = $('.fadeInBottom');
    
            fadeInBottom.each(function() {
                let boxOffset = $(this).offset().top;
                let scrollPos = $(window).scrollTop();
                let wh = $(window).height();
    
                if (scrollPos > boxOffset - wh + 100) {
                    $(this).addClass('animated');
                }
            });

        }); // window scroll end 

        const headerHeight = 100;

        $('a[href^="#"]').on('click', function(){
            const speed = 500;
            const href = $(this).attr("href");
            console.log(href);
            const target = $(href === "#" || href === "" ? 'body, html': href);
            const position = target.offset().top;

            $('body, html').animate({
                scrollTop: position
            }, speed, 'swing');

            return false;
        });


    });

    // FAQ accordion panel  
    $(function(){
        $('.faq dt').on('click', function(){
            $(this).next().slideToggle();
            $(this).toggleClass('open');
        });
    });


    //スクロールした際の動きを関数でまとめる
function PageTopAnime() {
    var scroll = $(window).scrollTop();
    if (scroll >= 200){//上から200pxスクロールしたら
        $('#page-top').removeClass('RightMove');//#page-topについているRightMoveというクラス名を除く
        $('#page-top').addClass('LeftMove');//#page-topについているLeftMoveというクラス名を付与
    }else{
        if(
            $('#page-top').hasClass('LeftMove')){//すでに#page-topにLeftMoveというクラス名がついていたら
            $('#page-top').removeClass('LeftMove');//LeftMoveというクラス名を除き
            $('#page-top').addClass('RightMove');//RightMoveというクラス名を#page-topに付与
        }
    }
}

// 画面をスクロールをしたら動かしたい場合の記述
$(window).scroll(function () {
PageTopAnime();/* スクロールした際の動きの関数を呼ぶ*/
});

// ページが読み込まれたらすぐに動かしたい場合の記述
$(window).on('load', function () {
PageTopAnime();/* スクロールした際の動きの関数を呼ぶ*/
});


// #page-topをクリックした際の設定
$('#page-top').click(function () {
$('body,html').animate({
    scrollTop: 0//ページトップまでスクロール
}, 500);//ページトップスクロールの速さ。数字が大きいほど遅くなる
return false;//リンク自体の無効化
});

//workspace

$(window).on('load',function(){
$("#splash").delay(1500).fadeOut('slow',function(){//ローディングエリア（splashエリア）を1.5秒でフェードアウトする記述
$('body').addClass('appear');//フェードアウト後bodyにappearクラス付与
var h = $(window).height();//ブラウザの高さを取得
$(".splashbg").css({
"border-width":h,//ボーダーの太さにブラウザの高さを代入
"animation-name":"backBoxAnime"//animation-nameを定義
}); 
});
$("#splash-logo").delay(1200).fadeOut('slow');//ロゴを1.2秒でフェードアウトする記述
});

//interview

// $(window).on('load',function(){
//     $("#splash-logo").delay(1200).fadeOut('slow');//ロゴを1.2秒でフェードアウトする記述
    
//     //=====ここからローディングエリア（splashエリア）を1.5秒でフェードアウトした後に動かしたいJSをまとめる
//     $("#splash").delay(1500).fadeOut('slow',function(){//ローディングエリア（splashエリア）を1.5秒でフェードアウトする記述
    
//     $('body').addClass('appear');//フェードアウト後bodyにappearクラス付与
    
//     });
//     //=====ここまでローディングエリア（splashエリア）を1.5秒でフェードアウトした後に動かしたいJSをまとめる
    
//     //=====ここから背景が伸びた後に動かしたいJSをまとめたい場合は
//     $('.splashbg').on('animationend', function() { 
//     //この中に動かしたいJSを記載
//     });
//     //=====ここまで背景が伸びた後に動かしたいJSをまとめる
    
//     });


} 