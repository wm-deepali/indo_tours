@if($blogs->isNotEmpty())
    <section class="listing-secV">
        <div class="container">
            <div class="heading">
                <h3>Related <span>Blogs</span></h3>
            </div>
            <div class="swiper-wrap">
                <div class="swiper thirdSilder">
                    <div class="swiper-wrapper">
                        @foreach($blogs as $blog)
                            <div class="swiper-slide">
                                <a href="{{ route('blog.detail', $blog->slug) }}" class="blog_card">
                                    <div class="img">
                                        <img loading="lazy" src="{{ $blog->featured_image_url }}" alt="{{ $blog->title }}">
                                        @if($blog->tag)<span class="tag">{{ $blog->tag }}</span>@endif
                                    </div>
                                    <div class="content">
                                        <h4>{{ $blog->title }}</h4>
                                        <p>{{ \Illuminate\Support\Str::limit($blog->short_description, 110) }}</p>
                                        <div class="btn btn-outline-primary">Read More</div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-group">
                    <button type="button" class="thirdSilder-prev btn-prev" aria-label="Previous">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 5l-7 7 7 7"/></svg>
                    </button>
                    <button type="button" class="thirdSilder-next btn-next" aria-label="Next">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 5l-7 7 7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>
@endif
