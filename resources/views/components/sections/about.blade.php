@props(['profile'])

<section id="about" class="py-16 sm:py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-72 h-72 bg-primary/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-primary/5 rounded-full translate-x-1/2 translate-y-1/2"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-primary/10 text-primary font-bold rounded-full text-sm mb-4">{{ __('portfolio.about.badge') }}</span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black mb-4">
                <span class="gradient-text">{{ __('portfolio.about.title') }}</span>
            </h2>
            <div class="section-divider mt-6"></div>
        </div>
        
        <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:gap-8 mb-12 sm:mb-16 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            <div class="group text-center p-6 sm:p-8 bg-gradient-to-br from-white to-gray-50 rounded-2xl card-hover border border-gray-100 hover:border-primary/30 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-primary/5 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="text-4xl sm:text-5xl lg:text-6xl font-black text-primary mb-2 relative">{{ $profile['age'] }}</div>
                <p class="text-gray-600 font-bold text-sm sm:text-base">{{ __('portfolio.about.years') }}</p>
            </div>
            <div class="group text-center p-6 sm:p-8 bg-gradient-to-br from-dark to-dark-light rounded-2xl card-hover relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-primary/20 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="text-4xl sm:text-5xl lg:text-6xl font-black text-primary mb-2 relative">{{ $profile['projectsCompleted'] }}</div>
                <p class="text-gray-300 font-bold text-sm sm:text-base">{{ __('portfolio.about.projects_done') }}</p>
            </div>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-center max-w-7xl mx-auto">
            <div class="order-2 lg:order-1" data-aos="fade-left">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-primary/20 to-primary/5 rounded-3xl transform rotate-3"></div>
                    <div class="relative">
                        <img src="https://placehold.co/600x700/1a1a1a/ff6b00?text=Full+Stack+Developer" 
                             alt="About Me" 
                             class="rounded-2xl shadow-2xl w-full border-4 border-white relative z-10">
                        

                    </div>
                </div>
            </div>
            
            <div class="order-1 lg:order-2" data-aos="fade-right">
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-6 text-dark">
                    {{ app()->getLocale() == 'ar' ? 'مطور Full Stack' : 'Full Stack Developer' }} <span class="text-primary">{{ __('portfolio.about.professional') }}</span>
                </h3>
                
                <div class="space-y-4 mb-8">
                    <div class="bg-gradient-to-r from-primary/5 to-transparent p-4 sm:p-5 rounded-xl {{ app()->getLocale() == 'ar' ? 'border-r-4' : 'border-l-4' }} border-primary">
                        <h4 class="text-base sm:text-lg font-bold text-dark mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ __('portfolio.about.summary') }}
                        </h4>
                        <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                            {{ $profile['bio'] }}
                        </p>
                    </div>
                    
                    <div class="bg-gradient-to-r from-dark/5 to-transparent p-4 sm:p-5 rounded-xl {{ app()->getLocale() == 'ar' ? 'border-r-4' : 'border-l-4' }} border-dark">
                        <h4 class="text-base sm:text-lg font-bold text-dark mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            {{ __('portfolio.about.goal') }}
                        </h4>
                        <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                            {{ $profile['goal'] }}
                        </p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                    <div class="flex items-center gap-3 p-3 sm:p-4 bg-gray-50 rounded-xl hover:bg-primary/5 transition-colors group">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-primary/10 group-hover:bg-primary rounded-xl flex items-center justify-center transition-colors flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500">{{ __('portfolio.about.email') }}</p>
                            <p class="font-bold text-dark text-sm truncate">{{ $profile['email'] }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 p-3 sm:p-4 bg-gray-50 rounded-xl hover:bg-primary/5 transition-colors group">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-dark group-hover:bg-primary rounded-xl flex items-center justify-center transition-colors flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500">{{ __('portfolio.about.phone') }}</p>
                            <p class="font-bold text-dark text-sm" dir="ltr">{{ $profile['phone'] }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 p-3 sm:p-4 bg-gray-50 rounded-xl hover:bg-primary/5 transition-colors group">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-primary/10 group-hover:bg-primary rounded-xl flex items-center justify-center transition-colors flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500">{{ __('portfolio.about.location') }}</p>
                            <p class="font-bold text-dark text-sm">{{ $profile['location'] }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 p-3 sm:p-4 bg-gray-50 rounded-xl hover:bg-primary/5 transition-colors group">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-dark group-hover:bg-primary rounded-xl flex items-center justify-center transition-colors flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500">{{ __('portfolio.about.education') }}</p>
                            <p class="font-bold text-dark text-xs sm:text-sm leading-tight">{{ $profile['education'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-3 p-3 sm:p-4 bg-gradient-to-r from-primary/10 to-transparent rounded-xl mb-8">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-primary rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">{{ __('portfolio.about.languages') }}</p>
                        <p class="font-bold text-dark text-sm">{{ $profile['languages'] }}</p>
                    </div>
                </div>
                
                <a href="#contact" class="inline-flex items-center justify-center gap-3 w-full sm:w-auto bg-gradient-to-r from-primary to-primary-light hover:from-primary-dark hover:to-primary text-white px-8 py-4 rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg shadow-primary/30 btn-glow">
                    <span>{{ __('portfolio.about.contact_now') }}</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
