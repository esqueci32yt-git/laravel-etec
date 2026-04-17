@props(['course'])

<div class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
    <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-secondary-100 flex items-center justify-center">
        <span class="text-primary-500 text-4xl">📚</span>
    </div>

    <div class="p-6">
        <div class="flex items-center justify-between mb-2">
            <h3 class="font-bold text-lg text-gray-900">{{ $course->name }}</h3>
            <span class="text-xs bg-accent-100 text-accent-700 px-3 py-1 rounded-full">
                {{ $course->category === 'technical' ? 'Técnico' : 'Integrado' }}
            </span>
        </div>

        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($course->description, 100) }}</p>

        @if($course->duration)
            <p class="text-sm text-gray-500 mb-4">⏱️ {{ $course->duration }}</p>
        @endif

        @if($course->highlights)
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($course->highlights as $highlight)
                    <span class="text-xs bg-primary-100 text-primary-700 px-2 py-1 rounded">{{ $highlight }}</span>
                @endforeach
            </div>
        @endif

        <a href="{{ route('courses.show', $course) }}" class="inline-block w-full text-center bg-primary-500 text-white py-2 rounded-lg hover:bg-primary-600 transition font-semibold">
            Saiba Mais
        </a>
    </div>
</div>
