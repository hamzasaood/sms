<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="actionDropdown_{{ $student->id }}" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-ellipsis-h"></i>
    </button>
    <div class="dropdown-menu" aria-labelledby="actionDropdown_{{ $student->id }}">
        <a class="dropdown-item" href="{{ route('view_student', ['id' => $student->id]) }}"><i class="fas fa-eye"></i> View</a>
        <a class="dropdown-item delete-button" data-confirm="Are you sure you want to delete this record?" href="{{ route('deletestudent', ['id' => $student->id]) }}"><i class="fas fa-trash"></i> Delete</a>
        <a class="dropdown-item" href="{{ route('editstudent', ['id' => $student->id]) }}"><i class="fas fa-edit"></i> Edit</a>
        <a class="dropdown-item" href="{{ route('studentfee', ['id' => $student->id]) }}"><i class="fas fa-print"></i> Create Fee</a>
        
        <a class="dropdown-item" href="{{ route('editfeeplan', ['id' => $student->id]) }}"><i class="fas fa-print"></i> Edit Fee</a>

        <a class="dropdown-item" href="{{ route('studentcard', ['id' => $student->id]) }}"><i class="fas fa-print"></i> Print Card</a>

        
    </div>
</div>
