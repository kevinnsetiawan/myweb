@extends('layouts.app')

@section('title', 'Semua Proyek — Kevin Setiawan')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="page-hero-content reveal">
                <a href="{{ route('home') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
                <span class="section-eyebrow">Arsip Karya &bull; {{ $projects->count() }} Proyek</span>
                <h1 class="page-title">Semua Proyek</h1>
                <p class="page-sub">
                    Kumpulan aplikasi web, mobile, dan proyek analisis data yang pernah saya bangun dan kelola.
                </p>
            </div>
        </div>
    </section>

    <section class="section projects-archive-section">
        <div class="container">
            @php
                $getProjectMeta = function($tech) {
                    $lower = strtolower($tech ?? '');
                    if (str_contains($lower, 'mobile') || str_contains($lower, 'android')) {
                        return ['slug' => 'mobile', 'cat' => 'Mobile App', 'icon' => 'fa-mobile-screen-button'];
                    }
                    if (str_contains($lower, 'python') || str_contains($lower, 'nlp') || str_contains($lower, 'data') || str_contains($lower, 'machine learning')) {
                        return ['slug' => 'data', 'cat' => 'Data & AI', 'icon' => 'fa-brain'];
                    }
                    return ['slug' => 'web', 'cat' => 'Web App', 'icon' => 'fa-globe'];
                };
            @endphp

            <div class="projects-toolbar reveal">
                <div class="filter-buttons" role="group" aria-label="Filter kategori proyek">
                    <button class="filter-btn active" data-filter="all">Semua</button>
                    <button class="filter-btn" data-filter="web">Web</button>
                    <button class="filter-btn" data-filter="mobile">Mobile</button>
                    <button class="filter-btn" data-filter="data">Data &amp; AI</button>
                </div>

                <div class="project-search-wrap">
                    <i class="fas fa-search"></i>
                    <input
                        type="search"
                        id="project-search"
                        class="project-search-input"
                        placeholder="Cari proyek atau teknologi..."
                        aria-label="Cari proyek atau teknologi"
                    >
                </div>
            </div>

            <div class="project-grid" id="projects-grid">
                @forelse($projects as $project)
                    @php $meta = $getProjectMeta($project->tech_stack); @endphp
                    <article
                        class="project-card spotlight-card reveal"
                        data-category="{{ $meta['slug'] }}"
                        data-search="{{ strtolower($project->title . ' ' . $project->description . ' ' . $project->tech_stack) }}"
                        data-tilt
                        data-tilt-max="4"
                        data-tilt-speed="400"
                        style="transition-delay: {{ $loop->index * 0.05 }}s;"
                    >
                        <div class="project-card-top">
                            <span class="project-category">
                                <i class="fas {{ $meta['icon'] }}"></i>
                                {{ $meta['cat'] }}
                            </span>
                            <span class="project-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h2 class="project-title">{{ ucfirst($project->title) }}</h2>
                        <p class="project-desc">{{ Str::limit($project->description, 130) }}</p>

                        <div class="project-tech">
                            @foreach(explode(',', $project->tech_stack ?? '') as $tech)
                                @if(trim($tech) !== '')
                                    <span class="tech-tag">{{ trim($tech) }}</span>
                                @endif
                            @endforeach
                        </div>

                        <div class="project-actions">
                            <button
                                type="button"
                                class="btn btn-ghost btn-sm open-project-modal"
                                data-title="{{ ucfirst($project->title) }}"
                                data-desc="{{ $project->description }}"
                                data-tech="{{ $project->tech_stack }}"
                                data-category="{{ $meta['cat'] }}"
                                data-url="{{ $project->url ?? '#' }}"
                            >
                                <i class="fas fa-expand"></i>
                                <span>Detail</span>
                            </button>

                            @if($project->url && $project->url !== '#')
                                <a href="{{ $project->url }}" class="btn btn-outline btn-sm" target="_blank" rel="noopener noreferrer">
                                    <span>Kunjungi</span>
                                    <i class="fas fa-arrow-up-right-from-square"></i>
                                </a>
                            @else
                                <span class="project-local-badge">Proyek Ini</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="project-card empty-state">
                        <p>Belum ada proyek yang ditemukan.</p>
                    </div>
                @endforelse
            </div>

            <div id="projects-empty-filter" class="empty-filter-state" style="display: none;">
                <i class="fas fa-folder-open"></i>
                <p>Tidak ada proyek yang cocok dengan filter atau pencarian Anda.</p>
            </div>
        </div>
    </section>
@endsection
