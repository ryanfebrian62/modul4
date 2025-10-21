<div class="card">
    <h3>{{ $student['name'] }}</h3>
    <p><strong>Jurusan:</strong>{{ $student['major'] }}</p>
    <p><strong>Umur:</strong>{{ $student['age'] }}Tahun</p>

    @if($student['age'] >= 22)
    <p>Status: <span style="color:green;">senior</span></p>
    @else
    <p>Status: <span style="color:blue;">junior</span></p
        @endif
    <h4>Mata Kuliah</h4>
    @forelse($student['courses'] as $course)
    <span class="courses">{{ $course }}</span>
    @empty
    <p>Tidak ada mata kuliah terdaftar.</p>
    @endforelse
</div>