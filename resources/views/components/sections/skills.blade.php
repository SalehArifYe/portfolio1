@props(['skills'])

<section id="skills" class="py-16 sm:py-20 lg:py-28 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-30">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #ff6b00 1px, transparent 0); background-size: 50px 50px; opacity: 0.1;"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-primary/10 text-primary font-bold rounded-full text-sm mb-4">{{ __('portfolio.skills.badge') }}</span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black mb-4">
                <span class="gradient-text">{{ __('portfolio.skills.title') }}</span>
            </h2>
            <p class="text-gray-600 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto mt-4">
                {{ __('portfolio.skills.description') }}
            </p>
            <div class="section-divider mt-6"></div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 max-w-7xl mx-auto">
            @foreach($skills as $index => $skill)
                <div class="group bg-white rounded-2xl p-6 sm:p-8 shadow-lg card-hover border border-gray-100 hover:border-primary/30 relative overflow-hidden" 
                     data-aos="fade-up" 
                     data-aos-delay="{{ $index * 100 }}">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary to-primary-light transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-right"></div>
                    
                    <div class="relative z-10">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-primary/10 to-primary/5 group-hover:from-primary group-hover:to-primary-light rounded-2xl flex items-center justify-center mb-6 transition-all duration-300 group-hover:shadow-lg group-hover:shadow-primary/30">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 text-primary group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $skill['icon'] }}"/>
                            </svg>
                        </div>
                        
                        <h3 class="text-lg sm:text-xl font-black text-dark mb-4 group-hover:text-primary transition-colors">{{ $skill['category'] }}</h3>
                        
                        <div class="space-y-3">
                            @foreach($skill['items'] as $item)
                                <div class="flex items-center gap-3 group/item">
                                    <div class="w-2 h-2 bg-primary/50 group-hover/item:bg-primary rounded-full transition-colors flex-shrink-0"></div>
                                    <span class="text-gray-600 font-medium text-sm sm:text-base group-hover/item:text-dark transition-colors">{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-16 sm:mt-20" data-aos="fade-up">
            <div class="relative max-w-4xl mx-auto">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary/20 via-primary/10 to-primary/20 rounded-3xl blur-xl"></div>
                
                <div class="relative bg-gradient-to-br from-dark to-dark-light rounded-2xl p-8 sm:p-10 lg:p-14 text-center overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-primary/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-primary/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-primary/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-4">{{ __('portfolio.skills.have_project') }}</h3>
                        <p class="text-gray-400 mb-8 text-sm sm:text-base lg:text-lg max-w-xl mx-auto">
                            {{ __('portfolio.skills.cta_description') }}
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="#contact" class="inline-flex items-center justify-center gap-3 bg-gradient-to-r from-primary to-primary-light hover:from-primary-dark hover:to-primary text-white px-8 py-4 rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg shadow-primary/30 btn-glow">
                                <span>{{ __('portfolio.skills.start_now') }}</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                            <a href="#projects" class="inline-flex items-center justify-center gap-3 bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold hover:bg-white/20 transition-all">
                                <span>{{ __('portfolio.skills.view_work') }}</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
