<x-dashboard-layout header="Blog Details" title="Blog Details">
    <div class="bg-white rounded-lg shadow max-w-4xl">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-900">{{ $blog->title }}</h2>
            <div class="flex space-x-2">
                @can('edit blogs')
                <a href="{{ route('blogs.edit', $blog) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Edit
                </a>
                @endcan
                @can('publish blogs')
                @if($blog->status === 'draft')
                <form action="{{ route('blogs.publish', $blog) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Publish
                    </button>
                </form>
                @endif
                @endcan
                <a href="{{ route('blogs.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Back
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <div>
                            <p class="text-sm text-gray-500">Author</p>
                            <p class="text-sm font-medium text-gray-900">{{ $blog->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $blog->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($blog->status) }}
                            </span>
                        </div>
                        @if($blog->published_at)
                        <div>
                            <p class="text-sm text-gray-500">Published</p>
                            <p class="text-sm font-medium text-gray-900">{{ $blog->published_at->format('F d, Y') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($blog->excerpt)
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <p class="text-gray-700 italic">{{ $blog->excerpt }}</p>
            </div>
            @endif

            <div class="prose max-w-none">
                <div class="whitespace-pre-wrap text-gray-700">{{ $blog->content }}</div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200 text-sm text-gray-500">
                <p>Created: {{ $blog->created_at->format('F d, Y \a\t g:i A') }}</p>
                @if($blog->updated_at !== $blog->created_at)
                    <p>Last updated: {{ $blog->updated_at->format('F d, Y \a\t g:i A') }}</p>
                @endif
            </div>
        </div>
    </div>
</x-dashboard-layout>

