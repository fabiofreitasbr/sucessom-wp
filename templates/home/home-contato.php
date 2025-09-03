<div class="bg-white relative">
    <div class="flex items-center justify-center p-4 md:p-8 lg:p-10">
        <div class="container mx-auto px-4 text-black text-center">
            <div
                class=" text-2xl md:text-3xl lg:text-4xl 2xl:text-5xl font-bold font-[FontePrincipal]">
                Contato
            </div>
        </div>
    </div>
    <section id="contato" class="pb-8 md:pb-16">
        <div class="container mx-auto px-4" id="contato">
            <div class="md:flex  gap-x-8 text-black">
                <div class="w-full md:w-1/2">
                    <div class="bg-white p-8">
                        <h3 class="text-black text-lg md:text-xl xl:text-2xl font-[FontePrincipal] uppercase font-bold pb-4">

                            POSSUI ALGUMA DÚVIDA?
                        </h3>
                        <p class="text-base xl:text-xl text-black">

                            Preencha nosso formulário ou entre em contato conosco <br />
                            para tirar dúvidas ou falar diretamente com nossa equipe!
                        </p>
                        <?php echo do_shortcode('[contact-form-7 id="b8e5ea3" title="Contato"]'); ?>
                    </div>
                </div>
                <div class="w-full md:w-1/2 text-black rounded-xl">
                    <div class="text-md md:text-lg p-8">
                        <div class="text-base lg:text-lg xl:text-2xl pb-4">
                            <h3 class="text-black text-lg md:text-xl xl:text-2xl font-[FontePrincipal] uppercase font-bold pb-4">
                                Será um prazer te atender!
                            </h3>
                            <p class="text-base xl:text-xl text-black">
                                Envie uma mensagem em nosso WhatsApp, mande um e-mail <br />
                                ou faça-nos uma visita!
                            </p>
                        </div>

                        <a href="<?php echo InfoVar::show('whatsapp'); ?>" target="_blank">
                            <div class="flex justify-start items-center px-2 pt-4 pb-6 rounded-lg hover:bg-gray-100 break-all text-black text-base md:text-lg xl:text-xl">
                                <div class="px-4 md:px-6">
                                    <i class="fab fa-whatsapp text-coolGray-900 h-8 w-8 md:h-10 md:w-10 xl:h-12 xl:w-12"></i>
                                </div>
                                <div>
                                    <div class="py-1 font-bold uppercase text-lime-500 font-[FontePrincipal]">
                                        WHATSAPP:
                                    </div>
                                    <div><?php echo InfoVar::show('whatsappShow'); ?></div>
                                </div>
                            </div>
                        </a>

                        <a href="<?php echo InfoVar::show('email'); ?>" target="_blank">
                            <div class="flex justify-start items-center px-2 pt-4 pb-6 rounded-lg hover:bg-gray-100 break-all text-black text-base md:text-lg xl:text-xl">
                                <div class="px-4 md:px-6">
                                    <i class="far fa-envelope text-coolGray-900 h-8 w-8 md:h-10 md:w-10 xl:h-12 xl:w-12"></i>
                                </div>
                                <div>
                                    <div class="py-1 font-bold uppercase text-lime-500 font-[FontePrincipal]">
                                        E-MAIL:
                                    </div>
                                    <div><?php echo InfoVar::show('emailShow'); ?></div>
                                </div>
                            </div>
                        </a>

                        <a href="<?php echo InfoVar::show('maps'); ?>" target="_blank">
                            <div class="flex justify-start items-center px-2 pt-4 pb-6 rounded-lg hover:bg-gray-100 break-all text-black text-base md:text-lg xl:text-xl">
                                <div class="px-4 md:px-6">
                                    <i class="fas fa-location-dot text-coolGray-900 h-8 w-8 md:h-10 md:w-10 xl:h-12 xl:w-12"></i>
                                </div>
                                <div>
                                    <div class="py-1 font-bold uppercase text-lime-500 font-[FontePrincipal]">
                                        ENDEREÇO:
                                    </div>
                                    <div><?php echo InfoVar::show('address1'); ?></div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>