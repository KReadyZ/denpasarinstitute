@if($errors->any())
  <div class="alert alert-error" role="alert" style="margin-bottom:20px;">
    <div style="font-weight:700;margin-bottom:6px;"><i class="fas fa-exclamation-triangle me-1"></i> Terjadi kesalahan validasi:</div>
    <ul style="margin:0;padding-left:20px;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
