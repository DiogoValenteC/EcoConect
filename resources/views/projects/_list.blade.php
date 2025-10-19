{{-- resources/views/projects/_list.blade.php --}}
@if($projects->isEmpty())
  <p class="text-slate-500">Nenhum projeto encontrado.</p>
@else
  <ul class="list-none space-y-4 p-0">
    @foreach($projects as $p)
      @include('projects._card', ['p' => $p])
    @endforeach
  </ul>

  {{-- se quiser paginação, mantém aqui; (não-ajax) --}}
  <div class="mt-4">
    {{ $projects->appends(['q' => request('q')])->links() }}
  </div>
@endif
