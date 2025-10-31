@extends('layouts.site')

@section('content')
<section class="sec-pad" aria-label="Blog">
  <div class="container">
    <div class="sec-title">
      <h3>Blog</h3>
      <p>Últimas publicaciones</p>
    </div>
    <div class="row">
      @forelse($posts as $post)
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="single-blog-style-one">
            @if($post->featured_image)
              <div class="img-box"><img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}"/></div>
            @endif
            <div class="meta-info">
              <a href="#" class="date-box">{{ optional($post->published_at)->format('d M Y') }}</a>
              @if($post->category)
                <a href="#" class="category">{{ $post->category }}</a>
              @endif
            </div>
            <a href="{{ route('blog.show', $post->slug) }}"><h3>{{ $post->title }}</h3></a>
            <p>{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
            <a href="{{ route('blog.show', $post->slug) }}" class="read-more">Leer más <i class="fa fa-angle-double-right"></i></a>
          </div>
        </div>
      @empty
        <div class="col-xs-12">
          <p>No hay publicaciones disponibles todavía.</p>
        </div>
      @endforelse
    </div>
    <div class="row">
      <div class="col-xs-12 text-center">
        {{ $posts->links() }}
      </div>
    </div>
  </div>
</section>

@include('pagina_web.partials.brands_carousel')
@include('pagina_web.partials.contact_info')
@endsection

