@extends('layout')

@section('content')
<div class="min-h-screen bg-slate-950 text-white">

    <div class="mx-auto max-w-7xl px-8 py-10">

        <div class="mb-10 flex items-center justify-between">

            <div>
                <h1 class="text-5xl font-black">
                    Prunable Models
                </h1>

                <p class="mt-2 text-slate-400">
                    Limpeza automática de registros antigos
                </p>
            </div>

            <form
                action="{{ route('prunable.run') }}"
                method="POST"
            >
                @csrf

                <button
                    class="rounded-2xl bg-red-500 px-6 py-4 font-bold cursor-pointer"
                >
                    🧹 Executar Prune
                </button>
            </form>

        </div>

        <div class="mb-8 grid gap-6 md:grid-cols-3">

            <div
                class="rounded-3xl border border-slate-800 bg-slate-900 p-6"
            >
                <div class="text-slate-400">
                    Total de Posts
                </div>

                <div class="mt-2 text-5xl font-black">
                    {{ $totalPosts }}
                </div>
            </div>

            <div
                class="rounded-3xl border border-red-500/30 bg-slate-900 p-6"
            >
                <div class="text-slate-400">
                    Serão Removidos
                </div>

                <div class="mt-2 text-5xl font-black text-red-400">
                    {{ $trashedPosts }}
                </div>
            </div>

            <div
                class="rounded-3xl border border-green-500/30 bg-slate-900 p-6"
            >
                <div class="text-slate-400">
                    Serão Mantidos
                </div>

                <div class="mt-2 text-5xl font-black text-green-400">
                    {{ $keep }}
                </div>
            </div>

        </div>

        <div
            class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900"
        >

            <table class="w-full">

                <thead class="bg-slate-950">

                    <tr>

                        <th class="px-6 py-4 text-left">
                            ID
                        </th>


                        <th class="px-6 py-4 text-left">
                            Title
                        </th>

                        <th class="px-6 py-4 text-left">
                            User
                        </th>

                        <th class="px-6 py-4 text-left">
                            Data
                        </th>

                        <th class="px-6 py-4 text-left">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($posts as $post)

                        <tr
                            class="border-t border-slate-800"
                        >

                            <td class="px-6 py-4">
                                {{ $post->id }}
                            </td>

                            <td class="px-6 py-4">
                                {{ str()->limit($post->title,10) }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $post->user->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $post->created_at->diffForHumans() }}
                            </td>

                            <td class="px-6 py-4">

                                @if ($post->trashed())

                                    <span
                                        class="rounded-xl bg-red-500/10 px-3 py-2 text-red-400"
                                    >
                                        🔴 Prunable
                                    </span>

                                @else

                                    <span
                                        class="rounded-xl bg-green-500/10 px-3 py-2 text-green-400"
                                    >
                                        🟢 Mantido
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


          </div>
          <div class="mt-4">
            {{ $posts->links() }}
          </div>

    </div>

</div>
@endsection