@if ($errors->any())
  <article role="alert">
    <strong>Verifique os campos:</strong>
    <ul>
      @foreach ($errors->all() as $error)
        <li class="error">{{ $error }}</li>
      @endforeach
    </ul>
  </article>
@endif
