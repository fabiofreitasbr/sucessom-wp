<div class="bg-coolGray-900 w-full py-10 sm:py-14  ">
    <div class="container mx-auto px-4 relative">
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-10 lg:gap-16 mt-[4rem] ">
            <div class="flex flex-col gap-4 md:gap-6 lg:gap-8 xl:gap-10 items-center md:items-start text-center md:text-left">
                <h2 class="text-3xl sm:text-4xl md:text-4xl lg:text-5xl xl:text-6xl text-white font-[FontePrincipal]">
                    <span class=" font-bold text-lime-300">Sucesso</span> em <br />
                    Cada <span class="font-bold text-lime-300">Evento</span>
                </h2>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl xl:text-3xl text-white font-light leading-snug max-w-xl">
                    Aluguel de som, iluminação, painel de LED e estrutura completa
                    para transformar qualquer ocasião em um espetáculo inesquecível.
                </p>

                <div class="flex mt-4">
                    <a href="<?php echo InfoVar::show('whatsapp'); ?>">
                    <button class="flex flex-row gap-2 rounded-lg py-2 px-5 sm:px-8 md:px-6 lg:px-10 xl:px-12 bg-lime-300 text-black text-sm sm:text-base lg:text-lg xl:text-xl uppercase font-bold items-center ">
                        <i
                            class="fas fa-info w-4 h-4 lg:w-6 lg:h-6"></i>
                        QUERO SABER MAIS
                    </button>
                    </a>
                </div>
            </div>
            <div class="flex justify-center md:justify-end">
                <img
                    src="<?php echo get_bloginfo('template_url'); ?>/img/img-banner.png"
                    alt="Logo - Sucessom"
                    priority
                    class="w-[280px] sm:w-[350px] md:w-[420px] lg:w-[520px] xl:w-[680px] h-auto " />
            </div>
        </div>
    </div>
</div>