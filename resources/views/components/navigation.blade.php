<nav class="glass shadow-lg sticky top-0 z-50 border-b border-gray-100" x-data="{ mobileMenuOpen: false, scrolled: false }" 
     @scroll.window="scrolled = window.scrollY > 50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 sm:h-20">
            <a href="{{ route('portfolio.index') }}" class="text-xl sm:text-2xl font-black group flex items-center gap-2">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-primary to-primary-light rounded-xl flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">
                    <span class="text-white font-black text-lg sm:text-xl">S</span>
                </div>
                <div>
                    <span class="text-dark">Saleh</span><span class="text-primary">.dev</span>
                </div>
            </a>
            
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('portfolio.index') }}#home" class="nav-link px-4 py-2 text-gray-700 hover:text-primary transition-all font-semibold relative group rounded-lg hover:bg-primary/5">
                    {{ __('portfolio.nav.home') }}
                    <span class="absolute bottom-1 right-4 left-4 h-0.5 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform origin-right rounded-full"></span>
                </a>
                <a href="{{ route('portfolio.index') }}#about" class="nav-link px-4 py-2 text-gray-700 hover:text-primary transition-all font-semibold relative group rounded-lg hover:bg-primary/5">
                    {{ __('portfolio.nav.about') }}
                    <span class="absolute bottom-1 right-4 left-4 h-0.5 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform origin-right rounded-full"></span>
                </a>
                <a href="{{ route('portfolio.index') }}#skills" class="nav-link px-4 py-2 text-gray-700 hover:text-primary transition-all font-semibold relative group rounded-lg hover:bg-primary/5">
                    {{ __('portfolio.nav.skills') }}
                    <span class="absolute bottom-1 right-4 left-4 h-0.5 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform origin-right rounded-full"></span>
                </a>
                <a href="{{ route('portfolio.index') }}#projects" class="nav-link px-4 py-2 text-gray-700 hover:text-primary transition-all font-semibold relative group rounded-lg hover:bg-primary/5">
                    {{ __('portfolio.nav.projects') }}
                    <span class="absolute bottom-1 right-4 left-4 h-0.5 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform origin-right rounded-full"></span>
                </a>
                <a href="{{ route('portfolio.index') }}#contact" class="nav-link px-4 py-2 text-gray-700 hover:text-primary transition-all font-semibold relative group rounded-lg hover:bg-primary/5">
                    {{ __('portfolio.nav.contact') }}
                    <span class="absolute bottom-1 right-4 left-4 h-0.5 bg-primary scale-x-0 group-hover:scale-x-100 transition-transform origin-right rounded-full"></span>
                </a>
            </div>
            
            <div class="hidden lg:flex items-center gap-3">
                <a href="{{ route('lang.switch', app()->getLocale() == 'ar' ? 'en' : 'ar') }}" 
                   class="flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl font-bold text-sm transition-all group">
                    @if(app()->getLocale() == 'ar')
                        <span class="text-xs">EN</span>
                        <svg class="w-4 h-4 text-gray-600 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                    @else
                        <span class="text-xs">عربي</span>
                        <svg class="w-4 h-4 text-gray-600 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                        </svg>
                    @endif
                </a>
                
                <a href="{{ route('portfolio.index') }}#contact" class="flex items-center gap-2 bg-gradient-to-r from-primary to-primary-light hover:from-primary-dark hover:to-primary text-white px-5 py-2.5 rounded-xl font-bold transition-all transform hover:scale-105 hover:shadow-lg hover:shadow-primary/30 btn-glow">
                    <span>{{ __('portfolio.nav.start_project') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
            
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-gray-100 hover:bg-primary/10 transition-colors">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div x-show="mobileMenuOpen" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="lg:hidden pb-6 space-y-1">
            <a href="{{ route('portfolio.index') }}#home" @click="mobileMenuOpen = false" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-primary hover:bg-primary/5 transition font-semibold rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                {{ __('portfolio.nav.home') }}
            </a>
            <a href="{{ route('portfolio.index') }}#about" @click="mobileMenuOpen = false" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-primary hover:bg-primary/5 transition font-semibold rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ __('portfolio.nav.about') }}
            </a>
            <a href="{{ route('portfolio.index') }}#skills" @click="mobileMenuOpen = false" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-primary hover:bg-primary/5 transition font-semibold rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                {{ __('portfolio.nav.skills') }}
            </a>
            <a href="{{ route('portfolio.index') }}#projects" @click="mobileMenuOpen = false" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-primary hover:bg-primary/5 transition font-semibold rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                {{ __('portfolio.nav.projects') }}
            </a>
            <a href="{{ route('portfolio.index') }}#contact" @click="mobileMenuOpen = false" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-primary hover:bg-primary/5 transition font-semibold rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ __('portfolio.nav.contact') }}
            </a>
            <div class="pt-4 px-4 space-y-3">
                <a href="{{ route('lang.switch', app()->getLocale() == 'ar' ? 'en' : 'ar') }}" 
                   class="flex items-center justify-center gap-2 w-full bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-bold transition">
                    @if(app()->getLocale() == 'ar')
                        <span>English</span>
                    @else
                        <span>عربي</span>
                    @endif
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                    </svg>
                </a>
                <a href="{{ route('portfolio.index') }}#contact" @click="mobileMenuOpen = false" class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-primary to-primary-light text-white px-6 py-3.5 rounded-xl font-bold transition shadow-lg shadow-primary/20">
                    <span>{{ __('portfolio.nav.start_project') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</nav>
