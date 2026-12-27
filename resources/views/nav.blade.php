@foreach(['Courses' => '/', 'My courses' => 'my-courses'] + (auth()->user()->hasRole('admin', 'instructor') ? ['Teach' => 'teach'] : []) + ['Check a certificate' => 'verify'] as $label => $path)
<li class="nav-item"><a class="nav-link {{ request()->is($path, "$path/*") ? 'active' : '' }}" href="{{ url($path) }}">{{ $label }}</a></li>
@endforeach
