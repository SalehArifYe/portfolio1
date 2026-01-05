@extends('layouts.app')

@section('title', $project['title'] . ' - صالح عارف')
@section('meta_description', $project['description'])

@push('styles')
<style>
.image-stack {
    position: relative;
    width: 100%;
    height: 300px;
    cursor: pointer;
}

@media (min-width: 640px) {
    .image-stack {
        height: 400px;
    }
}

.stack-image {
    position: absolute;
    width: 85%;
    height: 85%;
    object-fit: cover;
    border-radius: 1rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 3px solid white;
}

.stack-image:nth-child(1) {
    top: 0;
    right: 0;
    z-index: 3;
}

.stack-image:nth-child(2) {
    top: 20px;
    right: 20px;
    z-index: 2;
    filter: brightness(0.9);
}

.stack-image:nth-child(3) {
    top: 40px;
    right: 40px;
    z-index: 1;
    filter: brightness(0.8);
}

.image-stack:hover .stack-image:nth-child(1) {
    transform: rotate(-5deg) translateX(-10px);
}

.image-stack:hover .stack-image:nth-child(2) {
    transform: rotate(3deg) translateX(10px);
}

.image-stack:hover .stack-image:nth-child(3) {
    transform: rotate(-2deg) translateY(10px);
}

.gallery-modal {
    position: fixed;
    inset: 0;
    z-index: 100;
    background: rgba(0, 0, 0, 0.98);
    backdrop-filter: blur(10px);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    overflow-y: auto;
}

.gallery-modal.active {
    opacity: 1;
    visibility: visible;
}

.gallery-container {
    width: 100%;
    max-width: 500px;
    margin: 0 auto;
    padding: 1rem;
    padding-top: 60px;
    padding-bottom: 2rem;
    min-height: 100vh;
}

.gallery-main-image {
    width: 100%;
    height: auto;
    max-height: 60vh;
    object-fit: contain;
    border-radius: 1rem;
    margin-bottom: 1rem;
}

@media (min-width: 768px) {
    .gallery-container {
        max-width: 600px;
        padding-top: 80px;
    }
    .gallery-main-image {
        max-height: 70vh;
    }
}

.gallery-thumbnails {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    padding: 0.5rem;
    justify-content: flex-start;
    flex-wrap: nowrap;
    scrollbar-width: thin;
    scrollbar-color: #ff6b00 #333;
}

.gallery-thumbnails::-webkit-scrollbar {
    height: 6px;
}

.gallery-thumbnails::-webkit-scrollbar-track {
    background: #333;
    border-radius: 3px;
}

.gallery-thumbnails::-webkit-scrollbar-thumb {
    background: #ff6b00;
    border-radius: 3px;
}

.gallery-thumb {
    width: 60px;
    height: 80px;
    object-fit: cover;
    border-radius: 0.5rem;
    cursor: pointer;
    opacity: 0.5;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    flex-shrink: 0;
}

@media (min-width: 640px) {
    .gallery-thumb {
        width: 70px;
        height: 100px;
    }
}

.gallery-thumb:hover,
.gallery-thumb.active {
    opacity: 1;
    border-color: #ff6b00;
    transform: scale(1.05);
}

.gallery-close {
    position: fixed;
    top: 1rem;
    left: 1rem;
    width: 44px;
    height: 48px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10;
}

.gallery-close:hover {
    background: #ff6b00;
    transform: rotate(90deg);
}

.gallery-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.gallery-nav:hover {
    background: #ff6b00;
}

.gallery-nav.prev {
    right: 1rem;
}

.gallery-nav.next {
    left: 1rem;
}

@media (min-width: 768px) {
    .gallery-nav.prev {
        right: 2rem;
    }
    .gallery-nav.next {
        left: 2rem;
    }
}

.image-counter {
    position: absolute;
    bottom: -15px;
    left: -15px;
    background: linear-gradient(135deg, #ff6b00, #ff8533);
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: 1rem;
    box-shadow: 0 4px 15px rgba(255, 107, 0, 0.4);
    z-index: 10;
}
</style>
@endpush

@section('content')
<section class="py-16 md:py-24 gradient-bg relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="floating-shape w-96 h-96 bg-primary/20 top-10 -right-20" style="animation-delay: 0s;"></div>
        <div class="floating-shape w-72 h-72 bg-primary/15 bottom-20 -left-10" style="animation-delay: 2s;"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <a href="{{ route('portfolio.index') }}#projects" class="inline-flex items-center gap-2 text-white/80 hover:text-primary transition mb-8 group">
            <svg class="w-5 h-5 transform group-hover:{{ app()->getLocale() == 'ar' ? 'translate-x-1' : '-translate-x-1' }} transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M9 19l7-7-7-7' : 'M15 19l-7-7 7-7' }}"/>
            </svg>
            <span class="font-bold">{{ __('portfolio.project.back') }}</span>
        </a>

        <div class="max-w-4xl mx-auto text-center text-white" data-aos="fade-up">
            <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white px-5 py-2 rounded-full text-sm font-bold mb-6 border border-white/20">
                <span class="w-2 h-2 bg-primary rounded-full"></span>
                {{ $project['type'] }}
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black mb-6">{{ $project['title'] }}</h1>
            <p class="text-lg sm:text-xl text-gray-300 max-w-2xl mx-auto">{{ $project['description'] }}</p>
        </div>
    </div>
</section>

<section class="py-12 md:py-20 bg-white" x-data="imageGallery()">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            
            <div class="mb-16" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-black text-dark mb-8 flex items-center gap-3">
                    <div class="w-2 h-10 bg-gradient-to-b from-primary to-primary-light rounded-full"></div>
                    {{ __('portfolio.project.screenshots') }}
                </h2>
                
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <!-- Image Stack -->
                    <div class="image-stack" @click="openGallery(0)">
                        @if(isset($project['screenshots']) && count($project['screenshots']) >= 3)
                            <img src="{{ $project['screenshots'][0] }}" alt="Screenshot 1" class="stack-image">
                            <img src="{{ $project['screenshots'][1] }}" alt="Screenshot 2" class="stack-image">
                            <img src="{{ $project['screenshots'][2] }}" alt="Screenshot 3" class="stack-image">
                            <div class="image-counter">+{{ count($project['screenshots']) }}</div>
                        @else
                            <img src="{{ $project['image'] }}" alt="Screenshot 1" class="stack-image">
                            <img src="{{ $project['image'] }}" alt="Screenshot 2" class="stack-image">
                            <img src="{{ $project['image'] }}" alt="Screenshot 3" class="stack-image">
                            <div class="image-counter">+1</div>
                        @endif
                    </div>
                    
                    <div class="bg-gradient-to-br from-gray-50 to-white p-6 sm:p-8 rounded-2xl border border-gray-100">
                        <h3 class="text-xl font-bold text-dark mb-4">{{ __('portfolio.project.gallery') }}</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            {{ __('portfolio.project.gallery_description') }}
                        </p>
                        <button @click="openGallery(0)" class="inline-flex items-center gap-3 bg-gradient-to-r from-primary to-primary-light text-white px-6 py-3 rounded-xl font-bold hover:shadow-lg hover:shadow-primary/30 transition-all transform hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ __('portfolio.project.open_gallery') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="mb-12" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-black text-dark mb-6 flex items-center gap-3">
                    <div class="w-2 h-10 bg-gradient-to-b from-primary to-primary-light rounded-full"></div>
                    {{ __('portfolio.project.description') }}
                </h2>
                <div class="bg-gradient-to-br from-gray-50 to-white p-6 sm:p-8 rounded-2xl border border-gray-100">
                    <p class="text-gray-700 text-base sm:text-lg leading-relaxed">{{ $project['full_description'] }}</p>
                </div>
            </div>

            <div class="mb-12" data-aos="fade-up">
                <h2 class="text-2xl sm:text-3xl font-black text-dark mb-6 flex items-center gap-3">
                    <div class="w-2 h-10 bg-gradient-to-b from-primary to-primary-light rounded-full"></div>
                    {{ __('portfolio.project.technologies') }}
                </h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($project['tags'] as $tag)
                        <span class="skill-tag bg-gray-100 text-gray-700 px-5 py-3 rounded-xl text-sm sm:text-base font-bold border-2 border-transparent hover:border-primary hover:bg-primary hover:text-white transition-all cursor-default">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- CTA Section -->
            <div class="relative" data-aos="fade-up">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary/20 via-primary/10 to-primary/20 rounded-3xl blur-xl"></div>
                <div class="relative bg-gradient-to-br from-dark to-dark-light rounded-2xl p-8 md:p-12 text-center text-white overflow-hidden">
                    <!-- Decorative Elements -->
                    <div class="absolute top-0 right-0 w-40 h-40 bg-primary/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-primary/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-primary/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mb-4">{{ __('portfolio.project.similar_project') }}</h3>
                        <p class="text-gray-400 mb-8 text-sm sm:text-base lg:text-lg max-w-xl mx-auto">
                            {{ __('portfolio.project.help_description') }}
                        </p>
                        <a href="{{ route('portfolio.index') }}#contact" class="inline-flex items-center justify-center gap-3 bg-gradient-to-r from-primary to-primary-light hover:from-primary-dark hover:to-primary text-white px-8 py-4 rounded-xl font-bold transition-all transform hover:scale-105 shadow-lg shadow-primary/30 btn-glow">
                            <span>{{ __('portfolio.about.contact_now') }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Modal -->
    <div class="gallery-modal" :class="{ 'active': isOpen }" @keydown.escape.window="closeGallery()" @keydown.arrow-left.window="prevImage()" @keydown.arrow-right.window="nextImage()">
        <!-- Close Button -->
        <div class="gallery-close" @click="closeGallery()">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>

        <!-- Navigation Arrows -->
        <div class="gallery-nav prev" @click="prevImage()">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
        
        <div class="gallery-nav next" @click="nextImage()">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </div>

        <!-- Gallery Content -->
        <div class="gallery-container" @click.self="closeGallery()">
            <!-- Main Image -->
            <img :src="images[currentIndex]" alt="Gallery Image" class="gallery-main-image">
            
            <!-- Image Counter -->
            <div class="text-center text-white mb-4">
                <span class="text-primary font-bold text-xl" x-text="currentIndex + 1"></span>
                <span class="text-gray-500 mx-2">/</span>
                <span class="text-gray-400" x-text="images.length"></span>
            </div>
            
            <!-- Thumbnails -->
            <div class="gallery-thumbnails">
                <template x-for="(image, index) in images" :key="index">
                    <img :src="image" 
                         :alt="'Thumbnail ' + (index + 1)" 
                         class="gallery-thumb"
                         :class="{ 'active': currentIndex === index }"
                         @click="currentIndex = index">
                </template>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function imageGallery() {
    return {
        isOpen: false,
        currentIndex: 0,
        images: @json($project['screenshots'] ?? [$project['image']]),
        openGallery(index) {
            this.currentIndex = index;
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeGallery() {
            this.isOpen = false;
            document.body.style.overflow = '';
        },
        nextImage() {
            if (this.isOpen) {
                this.currentIndex = (this.currentIndex + 1) % this.images.length;
            }
        },
        prevImage() {
            if (this.isOpen) {
                this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
            }
        }
    };
}
</script>
@endpush
@endsection
