@props(['profile'])

<section id="contact" class="py-16 sm:py-20 lg:py-28 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-primary/5 rounded-full -translate-x-1/2 translate-y-1/2"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-primary/10 text-primary font-bold rounded-full text-sm mb-4">{{ __('portfolio.contact.badge') }}</span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black mb-4">
                <span class="gradient-text">{{ __('portfolio.contact.title') }}</span>
            </h2>
            <p class="text-gray-600 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto mt-4">
                {{ __('portfolio.contact.description') }}
            </p>
            <div class="section-divider mt-6"></div>
        </div>
        
        <div class="grid lg:grid-cols-5 gap-8 lg:gap-12 max-w-6xl mx-auto">
            <div class="lg:col-span-2" data-aos="fade-left">
                <div class="bg-gradient-to-br from-dark to-dark-light rounded-2xl p-6 sm:p-8 text-white h-full">
                    <h3 class="text-xl sm:text-2xl font-black mb-4">{{ __('portfolio.contact.info_title') }}</h3>
                    <p class="text-gray-400 mb-8 text-sm sm:text-base leading-relaxed">
                        {{ __('portfolio.contact.info_description') }}
                    </p>
                    
                    <div class="space-y-5">
                        <a href="mailto:{{ $profile['email'] }}" class="flex items-start gap-4 p-4 bg-white/5 hover:bg-white/10 rounded-xl transition-colors group">
                            <div class="w-12 h-12 bg-primary/20 group-hover:bg-primary rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                                <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-500 mb-1">{{ __('portfolio.about.email') }}</p>
                                <p class="font-bold text-white text-sm sm:text-base break-all group-hover:text-primary transition-colors">
                                    {{ $profile['email'] }}
                                </p>
                            </div>
                        </a>
                        
                        <a href="tel:{{ $profile['phone'] }}" class="flex items-start gap-4 p-4 bg-white/5 hover:bg-white/10 rounded-xl transition-colors group">
                            <div class="w-12 h-12 bg-primary/20 group-hover:bg-primary rounded-xl flex items-center justify-center flex-shrink-0 transition-colors">
                                <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">{{ __('portfolio.about.phone') }}</p>
                                <p class="font-bold text-white text-sm sm:text-base group-hover:text-primary transition-colors" dir="ltr">
                                    {{ $profile['phone'] }}
                                </p>
                            </div>
                        </a>
                        
                        <div class="flex items-start gap-4 p-4 bg-white/5 rounded-xl">
                            <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">{{ __('portfolio.about.location') }}</p>
                                <p class="font-bold text-white text-sm sm:text-base">{{ $profile['location'] }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <p class="text-sm text-gray-500 mb-4">{{ __('portfolio.contact.follow_on') }}</p>
                        <div class="flex gap-3">
                            <a href="#" class="w-11 h-11 bg-white/10 hover:bg-primary rounded-xl flex items-center justify-center text-white transition-all hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-11 h-11 bg-white/10 hover:bg-primary rounded-xl flex items-center justify-center text-white transition-all hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-11 h-11 bg-white/10 hover:bg-primary rounded-xl flex items-center justify-center text-white transition-all hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-11 h-11 bg-white/10 hover:bg-primary rounded-xl flex items-center justify-center text-white transition-all hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-3" data-aos="fade-right">
                <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-xl border border-gray-100">
                    <h3 class="text-xl sm:text-2xl font-black text-dark mb-2">{{ __('portfolio.contact.send_message') }}</h3>
                    <p class="text-gray-500 text-sm mb-6">{{ __('portfolio.contact.will_reply') }}</p>
                    
                    <form class="space-y-5" x-data="contactForm()" @submit.prevent="submitForm">
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2 text-sm">{{ __('portfolio.contact.full_name') }}</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           x-model="name"
                                           class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 border-2 border-gray-200 rounded-xl focus:border-primary transition text-sm bg-gray-50 focus:bg-white"
                                           placeholder="{{ __('portfolio.contact.enter_name') }}">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-bold mb-2 text-sm">{{ __('portfolio.about.email') }}</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <input type="email" 
                                           x-model="email"
                                           class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 border-2 border-gray-200 rounded-xl focus:border-primary transition text-sm bg-gray-50 focus:bg-white"
                                           placeholder="example@email.com"
                                           dir="ltr">
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2 text-sm">{{ __('portfolio.contact.subject') }}</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 {{ app()->getLocale() == 'ar' ? 'right-0 pr-4' : 'left-0 pl-4' }} flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       x-model="subject"
                                       class="w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-3.5 border-2 border-gray-200 rounded-xl focus:border-primary transition text-sm bg-gray-50 focus:bg-white"
                                       placeholder="{{ __('portfolio.contact.subject_placeholder') }}">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2 text-sm">{{ __('portfolio.contact.message') }}</label>
                            <textarea rows="5" 
                                      x-model="message"
                                      class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:border-primary transition resize-none text-sm bg-gray-50 focus:bg-white"
                                      placeholder="{{ __('portfolio.contact.message_placeholder') }}"></textarea>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-primary to-primary-light hover:from-primary-dark hover:to-primary text-white px-8 py-4 rounded-xl font-bold transition-all transform hover:scale-[1.02] shadow-lg shadow-primary/30 btn-glow flex items-center justify-center gap-3"
                                :disabled="loading"
                                :class="{ 'opacity-70 cursor-not-allowed': loading }">
                            <span x-show="!loading">{{ __('portfolio.contact.send') }}</span>
                            <span x-show="loading">{{ __('portfolio.contact.sending') }}</span>
                            <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <svg x-show="loading" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function contactForm() {
    return {
        name: '',
        email: '',
        subject: '',
        message: '',
        loading: false,
        submitForm() {
            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                alert(@json(__('portfolio.contact.thank_you')));
                this.name = '';
                this.email = '';
                this.subject = '';
                this.message = '';
            }, 1500);
        }
    }
}
</script>
@endpush
