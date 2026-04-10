<!doctype html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>taka</title>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/font.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/main.css" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/aos.css" />
    
    <script src="<?php echo get_template_directory_uri(); ?>/assets/css/tailwind.css"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/aos.js"></script>
</head>

<body>
    <header class="sticky top-0 z-40 bg-[#4f2c13] py-[10px] text-[#B8A79A]">
        <div
            class="flex flex-row items-center justify-between md:justify-start w-full gap-[100px]">
            <a href="/" class="transition-all duration-200 hover:opacity-85">
                <img
                    src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.webp"
                    class="w-[187px] md:w-[240px] lg:w-[280px] xl:w-[314px] h-auto object-contain"
                    alt="logo" />
            </a>
            <div
                class="hidden md:flex flex-1 flex flex-row justify-between items-center mr-[30px] md:mr-[60px] lg:mr-[90px] xl:mr-[115px]">
                <ul
                    class="flex flex-row gap-[50px] items-center font-inter text-[14px]">
                    <li><a href="<?php echo home_url('/#top'); ?>" class="transition-all duration-200 hover:opacity-85 hover:underline hover:underline-offset-2">TOP</a></li>
                    <li><a href="<?php echo home_url('/#products-information'); ?>" class="transition-all duration-200 hover:opacity-85 hover:underline hover:underline-offset-2">商品のご案内</a></li>
                    <li><a href="<?php echo home_url('/#about'); ?>" class="transition-all duration-200 hover:opacity-85 hover:underline hover:underline-offset-2">「焼き菓子Taka」の想い</a></li>
                </ul>
                <img
                    src="<?php echo get_template_directory_uri(); ?>/assets/images/instagram.svg"
                    class="w-[34px] h-auto object-contain"
                    alt="instagram" />
            </div>
            <div class="relative block md:hidden mr-[30px]">
                <button
                    type="button"
                    id="menu-toggle"
                    class="p-2 -m-2 text-[#C9A96A] hover:opacity-80 focus:outline-none"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    aria-label="メニューを開く">
                    <svg
                        width="20"
                        height="13"
                        viewBox="0 0 20 13"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <line y1="0.5" x2="20" y2="0.5" stroke="currentColor" />
                        <line y1="6.5" x2="20" y2="6.5" stroke="currentColor" />
                        <line y1="12.5" x2="20" y2="12.5" stroke="currentColor" />
                    </svg>
                </button>
                <div
                    id="mobile-menu"
                    class="fixed inset-0 top-0 left-0 w-full min-h-screen bg-[#2C1E13] z-50 flex flex-col gap-14 py-[18px] md:hidden"
                    aria-hidden="true">
                    <div class="flex flex-row items-center justify-end mr-[30px]">
                        <button
                            type="button"
                            id="menu-close"
                            class="p-2 -m-2 text-[#C9A96A] hover:opacity-80 focus:outline-none"
                            aria-expanded="false"
                            aria-controls="mobile-menu"
                            aria-label="メニューを開く">
                            <svg
                                width="20"
                                height="13"
                                viewBox="0 0 20 13"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <line y1="0.5" x2="20" y2="0.5" stroke="currentColor" />
                                <line y1="6.5" x2="20" y2="6.5" stroke="currentColor" />
                                <line y1="12.5" x2="20" y2="12.5" stroke="currentColor" />
                            </svg>
                        </button>
                    </div>

                    <ul
                        class="flex flex-col gap-14 font-inter text-[16px] text-[#B8A79A] mx-5">
                        <li>
                            <a href="#" class="transition-all duration-200 hover:opacity-85 hover:underline hover:underline-offset-2 hover:text-[#C9A96A]">TOP
                                <div class="flex flex-row items-center w-[170px]">
                                    <span class="w-full h-[1px] bg-[#C9A96A]"></span><span
                                        class="w-[7px] h-[7px] bg-[#C9A96A] rounded-full"></span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="transition-all duration-200 hover:opacity-85 hover:underline hover:underline-offset-2 hover:text-[#C9A96A]">メニュー1
                                <div class="flex flex-row items-center w-[170px]">
                                    <span class="w-full h-[1px] bg-[#C9A96A]"></span><span
                                        class="w-[7px] h-[7px] bg-[#C9A96A] rounded-full"></span>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="transition-all duration-200 hover:opacity-85 hover:underline hover:underline-offset-2 hover:text-[#C9A96A]">メニュー2
                                <div class="flex flex-row items-center w-[170px]">
                                    <span class="w-full h-[1px] bg-[#C9A96A]"></span><span
                                        class="w-[7px] h-[7px] bg-[#C9A96A] rounded-full"></span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <?php wp_head(); ?>
    </header>