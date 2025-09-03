<div class="bg-lime-100  relative" id="seguro">
    <div class="flex items-center justify-center p-4 md:p-8 lg:p-10">
        <div class="container mx-auto px-4 text-black text-center">
            <div
                class=" text-2xl md:text-3xl lg:text-4xl 2xl:text-5xl font-bold font-[FontePrincipal]">
                Serviços
            </div>
        </div>
    </div>
    <div class="container mx-auto  relative pb-8 lg:pb-16 " id="servicos">
        <div class="grid grid-col-1 gap-4 lg:gap-8 place-items-center w-full  ">
            <div class="w-full  grid grid-cols-2 md:grid-cols-4 gap-y-2 gap-2 md:gap-4 px-4 ">
                <?php
                $serviceList = [
                    [
                        "title" => "Aluguel de Som Profissional",
                        "slug" => "Aluguel_som",
                        "text" => "Caixas, amplificadores, microfones e sistemas de áudio para eventos de todos os tamanhos.",
                        "img" => get_template_directory_uri() . "/img/aluguel.png"
                    ],
                    [
                        "title" => "Iluminação Cênica e Decorativa",
                        "slug" => "Iluminação_decorativa",
                        "text" => "Luzes para criar ambientes únicos e valorizar a estética do seu evento.",
                        "img" => get_template_directory_uri() . "/img/iluminacao_cenica.png"
                    ],
                    [
                        "title" => "Iluminação e Efeitos",
                        "slug" => "Iluminação_efeitos",
                        "text" => "Moving heads, strobo, lasers e iluminação robótica para apresentações e festas.",
                        "img" => get_template_directory_uri() . "/img/iluminacao_efeitos.png"
                    ],
                    [
                        "title" => "Painel de LED Indoor",
                        "slug" => "Painel_led_Indoor",
                        "text" => "Telões de alta definição para eventos, com cores vivas e excelente visibilidade.",
                        "img" => get_template_directory_uri() . "/img/painel_led_indoor.png"
                    ],
                    [
                        "title" => "Painel de LED Outdoor",
                        "slug" => "Painel_led_Outdoor",
                        "text" => "Estrutura robusta e brilho reforçado para apresentações ao ar livre.",
                        "img" => get_template_directory_uri() . "/img/painel_led_outdoor.png"
                    ],
                    [
                        "title" => "Movie - Telão com Projetor",
                        "slug" => "Movie",
                        "text" => "Projeções de vídeos, transmissões ao vivo e apresentações de alta qualidade.",
                        "img" => get_template_directory_uri() . "/img/movie.png"
                    ],
                    [
                        "title" => "Estrutura e Palco",
                        "slug" => "Estrutura",
                        "text" => "Montagem de palco, praticáveis, box truss e coberturas com segurança e resistência.",
                        "img" => get_template_directory_uri() . "/img/estrutura.png"
                    ],
                    [
                        "title" => "Suporte Técnico e Operacional",
                        "slug" => "Suporte_tecnico",
                        "text" => "Equipe especializada para operação de som, luz, imagem e montagem durante o evento.",
                        "img" => get_template_directory_uri() . "/img/suporte_tecnico.png"
                    ]
                ];

                foreach ($serviceList as $singleService) {
                ?>
                    <div
                        class=" h-full md:h-full  text-green-50 break-words text-sm sm:text-xl md:text-2xl lg:text-4xl rounded-xl overflow-hidden ">
                        <div class="flex justify-center items-center relative">
                            <img
                                src="<?php echo $singleService['img']; ?>"
                                alt=""
                                class="w-full object-contain rounded-3xl" />
                            <div class=" absolute h-full flex flex-col justify-end text-center pb-6 px-4">
                                <h4 class=" text-[0.6rem] sm:text-[0.8rem] lg:text-sm xl:text-base font-medium leading-tight  ">
                                    <?php echo $singleService['title']; ?>
                                </h4>
                                <h1 class=" text-[0.6rem] sm:text-[0.6rem] lg:text-sm xl:text-base leading-tight font-normal"><?php echo $singleService['text']; ?></h1>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>

            </div>
            <div class="flex items-center justify-center md:justify-start  my-4">
                <a href="<?php echo InfoVar::show('whatsapp'); ?>">
                    <button
                        type="button"
                        class="flex flex-row gap-2 rounded-lg py-2 px-5 sm:px-8 md:px-6 lg:px-10 xl:px-12 bg-black text-lime-300 text-sm sm:text-base lg:text-lg xl:text-xl uppercase  items-center font-medium">
                        <i class="fas fa-phone w-4 h-4 lg:w-6 lg:h-6"></i>
                        <span>tenho interesse!</span>
                    </button>
                </a>
            </div>
        </div>
    </div>
</div>