<section id="contacto" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-bio-blue-dark/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-bio-green/10 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-bio-blue-dark tracking-tight">Contáctanos</h2>
            <p class="text-slate-500 mt-4 text-lg max-w-2xl mx-auto">
                Estamos disponibles en nuestras redes sociales y WhatsApp para resolver cualquier duda o agendar tus estudios.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <a 
                href="https://wa.me/{{ env('WA_URL') }}" 
                target="_blank"
                rel="noreferrer"
                class="group bg-slate-50 rounded-[2.5rem] p-10 text-center hover:-translate-y-4 transition-all duration-500 hover:bg-green-50 hover:shadow-xl hover:shadow-green-500/20 shadow-lg shadow-slate-200/50 block"
            >
                <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center text-green-500 text-4xl mb-6 group-hover:scale-110 transition-transform group-hover:bg-green-500 group-hover:text-white">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3 class="text-2xl font-bold text-bio-blue-dark mb-3">WhatsApp</h3>
                <p class="text-slate-500 mb-6">Contáctanos al instante para agendar citas o consultas.</p>
                <span class="inline-block px-6 py-2 rounded-full bg-white text-green-600 font-bold shadow-sm group-hover:bg-green-600 group-hover:text-white transition-colors">
                    Enviar mensaje
                </span>
            </a>
            <a 
                href="{{ env('FB_URL') }}" 
                target="_blank"
                rel="noreferrer"
                class="group bg-slate-50 rounded-[2.5rem] p-10 text-center hover:-translate-y-4 transition-all duration-500 hover:bg-blue-50 hover:shadow-xl hover:shadow-blue-500/20 shadow-lg shadow-slate-200/50 block"
            >
                <div class="w-20 h-20 mx-auto rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-4xl mb-6 group-hover:scale-110 transition-transform group-hover:bg-blue-600 group-hover:text-white">
                    <i class="fab fa-facebook-f"></i>
                </div>
                <h3 class="text-2xl font-bold text-bio-blue-dark mb-3">Facebook</h3>
                <p class="text-slate-500 mb-6">Síguenos para conocer nuestras promociones y noticias.</p>
                <span class="inline-block px-6 py-2 rounded-full bg-white text-blue-600 font-bold shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    Visitar página
                </span>
            </a>
            <a 
                href="{{ env('IG_URL') }}" 
                target="_blank"
                rel="noreferrer"
                class="group bg-slate-50 rounded-[2.5rem] p-10 text-center hover:-translate-y-4 transition-all duration-500 hover:bg-pink-50 hover:shadow-xl hover:shadow-pink-500/20 shadow-lg shadow-slate-200/50 block"
            >
                <div class="w-20 h-20 mx-auto rounded-full bg-pink-100 flex items-center justify-center text-pink-600 text-4xl mb-6 group-hover:scale-110 transition-transform group-hover:bg-gradient-to-tr group-hover:from-yellow-400 group-hover:via-pink-500 group-hover:to-purple-500 group-hover:text-white">
                    <i class="fab fa-instagram"></i>
                </div>
                <h3 class="text-2xl font-bold text-bio-blue-dark mb-3">Instagram</h3>
                <p class="text-slate-500 mb-6">Explora nuestro contenido y consejos sobre salud.</p>
                <span class="inline-block px-6 py-2 rounded-full bg-white text-pink-600 font-bold shadow-sm group-hover:bg-pink-500 group-hover:text-white transition-colors">
                    Seguir perfil
                </span>
            </a>
        </div>
    </div>
</section>