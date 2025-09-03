<header
    class="absolute w-full py-6 md:py-10 z-50 ">
    <div class="container mx-auto px-4">
        <div class="flex flex-row justify-between items-center h-auto">
            <div class="logo z-20 ">
                <a href="/">
                    <img
                        src="<?php echo get_bloginfo('template_url'); ?>/img/logo.png"
                        width={168}
                        height={112}
                        class="block h-[2rem]  md:bottom-2 md:h-[2rem] lg:h-[3rem] xl:h-[4rem] lg:-bottom-0 xl:-bottom-0  2xl:-bottom-2 w-auto "
                        alt="Logo - Esfera" />
                </a>
            </div>
            <nav class=" flex items-center gap-x-4 lg:gap-x-10  ">
                <ul class="hidden md:flex gap-x-[2rem]  lg:gap-x-[2.5rem] xl:gap-x-10 2xl:gap-x-[3rem] text-xs md:text-sm lg:text-base xl:text-xl 2xl:text-3xl font-medium items-center">
                    <li>
                        <a href="/" class="text-white hover:text-lime-300">
                            Início
                        </a>
                    </li>
                    <li>
                        <a
                            href="#sobre"
                            class="text-white hover:text-lime-300">
                            Sobre
                        </a>
                    </li>
                    <li>
                        <a
                            href="#servicos"
                            class="text-white hover:text-lime-300">
                            Serviços
                        </a>
                    </li>
                    <li>
                        <a
                            href="#contato"
                            class="text-white hover:text-lime-300">
                            Contato
                        </a>
                    </li>
                </ul>
                <div id="mobile-menu-hamburger" class="flex items-center gap-x-4 md:hidden">
                    <div class="z-20 block md:hidden">
                        <div class="hamburger hamburger--squeeze">
                            <div class=" hamburger-box">
                                <div class="hamburger-inner"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</header>
<nav id="header-bar-mobile"
    class="block md:hidden z-40 w-full h-screen bg-coolGray-950 fixed px-6 pt-28 transition-all duration-300 ease-in-out -right-full">
    <div class="container mx-auto">
        <ul class="flex flex-col gap-5 xl:gap-10 text-xl font-medium">
            <li>
                <a onClick={menuBurger} href="/" class="text-white">
                    Início
                </a>
            </li>
            <li>
                <a
                    onClick={menuBurger}
                    href="#sobre"
                    class="text-white">
                    Sobre
                </a>
            </li>

            <li>
                <a
                    onClick={menuBurger}
                    href="#servicos"
                    class="text-white">
                    Serviços
                </a>
            </li>
            <li>
                <a onClick={menuBurger} href="#contato" class="text-white">
                    Contato
                </a>
            </li>
        </ul>
    </div>
</nav>