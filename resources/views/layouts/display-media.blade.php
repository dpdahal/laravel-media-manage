@if(!empty($page->files_field))
    @foreach($page->files_field as $file)
        @php
            $fileType = $file['type'] ?? '';
            $fileUrl = url($file['original'] ?? '');
            $ext = pathinfo($fileUrl, PATHINFO_EXTENSION);
        @endphp
        @if($fileType === 'video')
            <video controls>
                <source src="{{ $fileUrl }}" type="video/{{ $ext }}">
                Your browser does not support the video tag.
            </video>
        @elseif($fileType === 'image')
            <picture>
                <source srcset="{{ url($file['sizes']['desktop'] ?? $file['original']) }}" media="(min-width: 1025px)">
                <source srcset="{{ url($file['sizes']['tablet'] ?? $file['original']) }}" media="(min-width: 768px)">
                <source srcset="{{ url($file['sizes']['mobile'] ?? $file['original']) }}" media="(min-width: 480px)">
                <img src="{{ url($file['sizes']['thumbnail'] ?? $file['original']) }}" alt="Image"
                     style="{{$style ?? ''}}" class="{{$class ?? ''}}">
            </picture>
        @elseif($fileType === 'pdf')
            <iframe src="{{ $fileUrl }}" width="100%" height="400px"></iframe>
            <a href="{{ $fileUrl }}" target="_blank">Download PDF</a>
        @elseif(in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'csv', 'txt', 'zip', 'rar']))
            <a href="{{ $fileUrl }}" target="_blank">
                <i class="bi bi-file-earmark-text"></i> {{ basename($fileUrl) }}
            </a>
        @else
            <a href="{{ $fileUrl }}" target="_blank">Download File</a>
        @endif
    @endforeach
@endif
