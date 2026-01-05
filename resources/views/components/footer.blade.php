<footer class="bg-gradient-to-b from-dark to-black text-gray-300 relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 30px 30px;"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="py-12 sm:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <div class="lg:col-span-2">
                    <a href="#home" class="inline-flex items-center gap-3 mb-6 group">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary-light rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">
                            <span class="text-white font-black text-xl">S</span>
                        </div>
                        <div class="text-2xl font-black">
                            <span class="text-white">Saleh</span><span class="text-primary">.dev</span>
                        </div>
                    </a>
                    <p class="text-gray-400 leading-relaxed text-sm sm:text-base max-w-md mb-6">
                        {{ __('portfolio.footer.description') }}
                    </p>
                    
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-white/5 hover:bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 hover:bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 hover:bg-primary rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all hover:scale-110">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-8 h-0.5 bg-primary rounded"></span>
                        {{ __('portfolio.footer.quick_links') }}
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="#home" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                                {{ __('portfolio.nav.home') }}
                            </a>
                        </li>
                        <li>
                            <a href="#about" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                                {{ __('portfolio.nav.about') }}
                            </a>
                        </li>
                        <li>
                            <a href="#skills" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                                {{ __('portfolio.nav.skills') }}
                            </a>
                        </li>
                        <li>
                            <a href="#projects" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                                {{ __('portfolio.nav.projects') }}
                            </a>
                        </li>
                        <li>
                            <a href="#contact" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                                {{ __('portfolio.nav.contact') }}
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-8 h-0.5 bg-primary rounded"></span>
                        {{ __('portfolio.footer.services') }}
                    </h4>
                    <ul class="space-y-3">
                        <li class="text-gray-400 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span>
                            {{ __('portfolio.footer.flutter_dev') }}
                        </li>
                        <li class="text-gray-400 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span>
                            {{ __('portfolio.footer.laravel_dev') }}
                        </li>
                        <li class="text-gray-400 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span>
                            {{ __('portfolio.footer.api_design') }}
                        </li>
                        <li class="text-gray-400 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span>
                            {{ __('portfolio.footer.databases') }}
                        </li>
                        <li class="text-gray-400 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-primary rounded-full"></span>
                            UI/UX Design
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="border-t border-white/10 py-6">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-sm text-center sm:text-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}">
                    © {{ date('Y') }} <span class="text-primary font-bold">Saleh.dev</span> - {{ __('portfolio.footer.rights') }}
                </p>
                <div class="flex items-center gap-2 text-gray-500 text-sm">
                    <span>{{ __('portfolio.footer.made_with') }}</span>
                    <svg class="w-4 h-4 text-red-500 animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                    <span>{{ __('portfolio.footer.in_yemen') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <a href="#home" class="fixed bottom-6 left-6 w-12 h-12 bg-primary hover:bg-primary-dark text-white rounded-xl flex items-center justify-center shadow-lg shadow-primary/30 transition-all hover:scale-110 z-50 opacity-0 invisible" 
       id="backToTop"
       x-data="{ show: false }"
       x-init="window.addEventListener('scroll', () => { show = window.scrollY > 500 })"
       :class="{ 'opacity-100 visible': show, 'opacity-0 invisible': !show }">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </a>
</footer>
