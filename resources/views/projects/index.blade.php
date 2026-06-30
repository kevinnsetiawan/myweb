@extends('layouts.app')

@section('content')
    <section class="hero" style="min-height: 40vh; padding-top: 120px; padding-bottom: 2rem;">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
        </div>
        <div class="container" style="text-align: center;">
            <span class="section-label reveal">Proyek</span>
            <h1 class="hero-title reveal" style="transition-delay: 0.1s; font-size: 3.5rem;">Semua Proyek</h1>
            <p class="hero-desc reveal" style="transition-delay: 0.2s; margin: 0 auto;">Kumpulan proyek yang telah saya kerjakan.</p>
        </div>
    </section>

    <section id="projects" style="padding-top: 0;">
        <div class="container">
            @php
                $categories = ['all', 'web', 'mobile', 'data'];
                $getCategory = function($tech) {
                    $lower = strtolower($tech ?? '');
                    if (str_contains($lower, 'mobile') || str_contains($lower, 'android')) return 'mobile';
                    if (str_contains($lower, 'python') || str_contains($lower, 'nlp') || str_contains($lower, 'data') || str_contains($lower, 'machine learning')) return 'data';
                    return 'web';
                };
            @endphp

            <div class="filter-buttons reveal">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="web">Web</button>
                <button class="filter-btn" data-filter="mobile">Mobile</button>
                <button class="filter-btn" data-filter="data">Data</button>
            </div>

            <div class="project-grid">
                @forelse($projects as $project)
                <div class="project-card glass-card reveal" data-category="{{ $getCategory($project->tech_stack) }}" style="transition-delay: {{ $loop->index * 0.05 }}s;">
                    <h3 class="project-title">{{ $project->title }}</h3>
                    <p class="project-desc">{{ Str::limit($project->description, 120) }}</p>
                    <div class="project-tech">
                        @foreach(explode(',', $project->tech_stack ?? '') as $tech)
                        <span class="tech-tag">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                    <a href="{{ $project->url ?? '#' }}" class="btn btn-outline btn-sm" target="_blank">Kunjungi Proyek <i class="fas fa-arrow-right"></i></a>
                </div>
                @empty
                <div class="project-card glass-card" style="grid-column: 1 / -1; text-align: center;">
                    <p style="color: var(--text-muted);">No projects found yet.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
