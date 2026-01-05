@props(['projects'])

<section id="projects" class="py-16 sm:py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="absolute top-20 left-0 w-96 h-96 bg-primary/5 rounded-full -translate-x-1/2 blur-3xl"></div>
    <div class="absolute bottom-20 right-0 w-96 h-96 bg-primary/5 rounded-full translate-x-1/2 blur-3xl"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12 sm:mb-16" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-primary/10 text-primary font-bold rounded-full text-sm mb-4">{{ __('portfolio.projects.badge') }}</span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black mb-4">
                <span class="gradient-text">{{ __('portfolio.projects.title') }}</span>
            </h2>
            <p class="text-gray-600 text-sm sm:text-base lg:text-lg max-w-2xl mx-auto mt-4">
                {{ __('portfolio.projects.description') }}
            </p>
            <div class="section-divider mt-6"></div>
        </div>
        
        <div class="flex flex-wrap justify-center gap-6 lg:gap-8">
            @foreach($projects as $index => $project)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-lg card-hover border border-gray-100 hover:border-primary/30 flex flex-col w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-22px)]" 
                     data-aos="fade-up" 
                     data-aos-delay="{{ $index * 100 }}">
                    <div class="relative h-48 sm:h-56 lg:h-64 overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                        <img src="{{ $project['image'] }}" 
                             alt="{{ $project['title'] }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-dark/90 via-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform group-hover:translate-y-0 translate-y-4">
                            <a href="{{ route('project.show', $project['id']) }}" 
                               class="bg-white/90 backdrop-blur-sm text-dark px-6 py-3 rounded-xl font-bold hover:bg-primary hover:text-white transition-colors flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span>{{ __('portfolio.projects.quick_view') }}</span>
                            </a>
                        </div>
                        
                        <div class="absolute top-4 right-4 w-10 h-10 bg-primary text-white rounded-xl flex items-center justify-center font-black text-lg shadow-lg">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                    
                    <div class="p-5 sm:p-6 lg:p-8 flex flex-col flex-grow">
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-black text-dark mb-3 group-hover:text-primary transition-colors">
                            {{ $project['title'] }}
                        </h3>
                        
                        <p class="text-gray-600 mb-5 leading-relaxed text-sm sm:text-base flex-grow line-clamp-3">
                            {{ $project['description'] }}
                        </p>
                        
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($project['tags'] as $tag)
                                <span class="skill-tag bg-gray-100 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-bold cursor-default">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                        
                        <a href="{{ route('project.show', $project['id']) }}" 
                           class="group/btn w-full bg-gradient-to-r from-dark to-dark-light hover:from-primary hover:to-primary-light text-white px-6 py-3.5 rounded-xl font-bold transition-all duration-300 flex items-center justify-center gap-3">
                            <span>{{ __('portfolio.projects.view_details') }}</span>
                            <svg class="w-5 h-5 transform group-hover/btn:{{ app()->getLocale() == 'ar' ? '-translate-x-1' : 'translate-x-1' }} transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        

    </div>
</section>
