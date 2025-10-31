@extends('layouts.site')

@section('content')
<section class="sec-pad" aria-label="Entrada del blog">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <article class="single-blog-post">
          <header>
            <h1>{{ $post->title }}</h1>
            <p class="text-muted">{{ optional($post->published_at)->format('d M Y') }} @if($post->category) • {{ $post->category }} @endif</p>
          </header>
          @if($post->featured_image)
            <p><img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" class="img-responsive"/></p>
          @endif
          <div class="post-content">
            {!! $post->content !!}
          </div>
        </article>
        <p><a href="{{ route('blog.index') }}" class="btn btn-default">← Volver al Blog</a></p>
      </div>
      <div class="col-md-4">
        <aside>
          <div class="sidebar-widget">
            <h4>Últimas entradas</h4>
            <ul class="list-unstyled">
              @foreach(\App\Models\Post::published()->latest('published_at')->take(5)->get() as $latest)
                <li><a href="{{ route('blog.show', $latest->slug) }}">{{ $latest->title }}</a></li>
              @endforeach
            </ul>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>
@include('pagina_web.partials.brands_carousel')
@include('pagina_web.partials.contact_info')
@endsection

