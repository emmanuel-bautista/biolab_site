<section id="equipo" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16 animate__animated animate__fadeInUp">
            <h2 class="text-bio-green font-black uppercase tracking-tighter text-4xl mb-4 italic">Nuestro Equipo</h2>
            {{-- <h3 class="text-3xl font-bold text-bio-blue-dark">Profesionales a tu servicio</h3> --}}
        </div>
        
        
        <div class="flex flex-col md:flex-row gap-8 justify-center max-w-4xl mx-auto">
            <!-- Team Member 1 -->
            <div class="group relative w-full md:w-1/2 rounded-2xl overflow-hidden shadow-2xl aspect-[2/3] animate__animated animate__fadeInUp">
                <img src="/img/team_member_1.png" alt="Miembro del equipo 1" class="block w-full h-full object-cover object-top transition-transform duration-700 scale-[1.02] group-hover:scale-[1.12]">
                
                <!-- Desktop Overlay (Hover) -->
                <div class="hidden md:flex absolute inset-0 bg-gradient-to-t from-bio-blue-dark via-bio-blue-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex-col justify-end p-8">
                    <div class="translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        <h4 class="text-2xl font-bold text-white mb-1">Q.C. Nombre Apellido</h4>
                        <p class="text-bio-green font-bold mb-4 uppercase text-sm tracking-wider">Químico Clínico</p>
                        <div class="w-12 h-1 bg-bio-green mb-4"></div>
                        <p class="text-white/90 text-base leading-relaxed">
                            Especialista en análisis clínicos con amplia experiencia garantizando la precisión y confiabilidad en cada resultado para tu bienestar.
                        </p>
                    </div>
                </div>

                <!-- Mobile Overlay (Always visible) -->
                <div class="md:hidden absolute inset-0 bg-gradient-to-t from-bio-blue-dark via-bio-blue-dark/60 to-transparent flex flex-col justify-end p-6">
                    <h4 class="text-xl font-bold text-white mb-1">Q.C. Nombre Apellido</h4>
                    <p class="text-bio-green font-bold uppercase text-xs tracking-wider">Químico Clínico</p>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="group relative w-full md:w-1/2 rounded-2xl overflow-hidden shadow-2xl aspect-[2/3] animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                <img src="/img/team_member_2.png" alt="Miembro del equipo 2" class="block w-full h-full object-cover object-top transition-transform duration-700 scale-[1.02] group-hover:scale-[1.12]">
                
                <!-- Desktop Overlay (Hover) -->
                <div class="hidden md:flex absolute inset-0 bg-gradient-to-t from-bio-blue-dark via-bio-blue-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex-col justify-end p-8">
                    <div class="translate-y-8 group-hover:translate-y-0 transition-transform duration-500">
                        <h4 class="text-2xl font-bold text-white mb-1">Q.F.B. Nombre Apellido</h4>
                        <p class="text-bio-green font-bold mb-4 uppercase text-sm tracking-wider">Química Farmacéutica Bióloga</p>
                        <div class="w-12 h-1 bg-bio-green mb-4"></div>
                        <p class="text-white/90 text-base leading-relaxed">
                            Comprometida con el trato humano y la excelencia técnica, enfocada en brindar atención de calidad y calidez a todos nuestros pacientes.
                        </p>
                    </div>
                </div>

                <!-- Mobile Overlay (Always visible) -->
                <div class="md:hidden absolute inset-0 bg-gradient-to-t from-bio-blue-dark via-bio-blue-dark/60 to-transparent flex flex-col justify-end p-6">
                    <h4 class="text-xl font-bold text-white mb-1">Q.F.B. Nombre Apellido</h4>
                    <p class="text-bio-green font-bold uppercase text-xs tracking-wider">Química Farmacéutica Bióloga</p>
                </div>
            </div>
        </div>
    </div>
</section>
