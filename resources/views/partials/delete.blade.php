<form action="{{ $url }}" method="POST" data-confirm="{{ $warning }}"
      onsubmit="return confirm(this.dataset.confirm)">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
</form>
