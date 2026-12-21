@if(!empty($category->why_choose_items))
    <section class="listing-secV why-choose">
        <div class="container">
            <div class="heading">
                <h3>{{ $category->why_choose_heading ?: 'Why Choose Us' }}</h3>
                @if($category->why_choose_description)
                    <p>{{ $category->why_choose_description }}</p>
                @endif
            </div>

            <div class="why-grid">
                @foreach($category->why_choose_items as $item)
                    <div class="why-item">
                        @if(!empty($item['icon']))
                            <img loading="lazy" src="{{ asset('storage/' . $item['icon']) }}" alt="">
                        @endif
                        <h4>{{ $item['title'] }}</h4>
                        <p>{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .why-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 24px; margin-top: 40px; }
        .why-item { padding: 24px; border: 1px solid var(--border); border-radius: 14px; background: #fff; text-align: center; }
        .why-item img { width: 56px; height: 56px; object-fit: contain; margin: 0 auto 14px; }
        .why-item h4 { font-size: 18px; font-weight: 600; margin-bottom: 8px; }
        .why-item p { font-size: 14px; line-height: 1.6; }
    </style>
@endif
