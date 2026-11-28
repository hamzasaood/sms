<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="actionDropdown_{{ $student->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-ellipsis-h"></i>
    </button>
    <div class="dropdown-menu" aria-labelledby="actionDropdown_{{ $student->id }}">
       {{--  <a class="dropdown-item delete-button" data-confirm="Are you sure you want to delete this record?" href="{{ route('deletestudent', ['id' => $student->id]) }}"><i class="fas fa-trash"></i> Delete</a>
       --}}
       <a class="dropdown-item" href="{{ route('editvoucher', ['id' => $student->id]) }}"><i class="fas fa-edit"></i> Edit</a>
        
        
    </div>
</div>
