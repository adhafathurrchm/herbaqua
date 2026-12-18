@extends('layouts.app')

@section('title', 'Database Spesies Tumbuhan Akuatik — Herbaquatic Indonesia')
@section('hide_header', 'true')

@push('styles')
<style>
  /* Botanical Database Explorer Styles */
  .db-page {
    background-color: var(--color-bg-light);
    min-height: 80vh;
    padding-bottom: 90px;
  }

  .db-hero {
    background: linear-gradient(180deg, #FFFFFF 0%, rgba(247, 245, 240, 0.7) 100%);
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    padding: 28px 0 40px;
  }

  @media (min-width: 768px) {
    .db-hero {
      padding: 48px 0 36px;
    }
  }

  .db-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12.5px;
    color: var(--color-text-muted);
    margin-bottom: 16px;
  }

  .db-breadcrumb a {
    color: var(--color-forest);
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition-smooth);
  }

  .db-breadcrumb a:hover {
    color: var(--color-terracotta);
  }

  .db-hero-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 24px;
    flex-wrap: wrap;
    margin-bottom: 28px;
  }

  .db-hero-title-box {
    max-width: 680px;
  }

  .db-stat-chips {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .db-stat-chip {
    display: inline-flex;
    align-items: center;
    min-height: 44px;
    gap: 8px;
    padding: 8px 14px;
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: var(--radius-full);
    font-size: 13px;
    font-weight: 600;
    color: var(--color-forest-dark);
    text-decoration: none;
    transition: var(--transition-smooth);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
  }

  @media (min-width: 768px) {
    .db-stat-chip {
      min-height: 0;
      padding: 7px 16px;
    }
  }

  .db-stat-chip:hover, .db-stat-chip.active {
    background: var(--color-primary-dark);
    color: #FFFFFF;
    border-color: var(--color-primary-dark);
    transform: translateY(-2px);
  }

  .db-stat-chip .chip-count {
    background: rgba(0, 0, 0, 0.08);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
  }

  .db-stat-chip.active .chip-count {
    background: rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
  }

  /* Control Panel & Search */
  .db-controls-card {
    background: #FFFFFF;
    border-radius: var(--radius-xl);
    padding: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    border: 1px solid rgba(0, 0, 0, 0.06);
    margin-top: -20px;
    position: relative;
    z-index: 10;
  }

  @media (min-width: 768px) {
    .db-controls-card {
      padding: 20px 24px;
      margin-top: -24px;
    }
  }

  .db-controls-row {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 14px;
  }

  @media (min-width: 1024px) {
    .db-controls-row {
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
  }

  .db-search-form {
    flex: 1;
    min-width: 0;
    width: 100%;
    position: relative;
  }

  @media (min-width: 1024px) {
    .db-search-form {
      min-width: 280px;
      width: auto;
    }
  }

  .db-search-input-box {
    display: flex;
    align-items: center;
    background: var(--color-bg-neutral);
    border: 1.5px solid rgba(0, 0, 0, 0.08);
    border-radius: var(--radius-full);
    padding: 6px 8px 6px 18px;
    transition: var(--transition-smooth);
  }

  .db-search-input-box:focus-within {
    border-color: var(--color-forest);
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(19, 75, 53, 0.12);
  }

  .db-search-input-box svg {
    color: var(--color-sage);
    flex-shrink: 0;
  }

  .db-search-input {
    flex: 1;
    border: none;
    background: transparent;
    outline: none;
    padding: 8px 12px;
    font-size: 14.5px;
    font-family: inherit;
    color: var(--color-text-main);
  }

  .db-search-btn {
    min-height: 40px;
    padding: 8px 18px;
    background: var(--color-forest);
    color: #FFFFFF;
    border: none;
    border-radius: var(--radius-full);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
    transition: var(--transition-smooth);
  }

  .db-search-btn:hover {
    background: var(--color-primary-dark);
  }

  .db-filter-buttons {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
  }

  .db-region-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 8px 14px;
    border-radius: var(--radius-md);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--color-text-body);
    text-decoration: none;
    background: var(--color-bg-neutral);
    transition: var(--transition-smooth);
  }

  .db-region-btn:hover {
    color: var(--color-forest-dark);
    background: rgba(0,0,0,0.06);
  }

  .db-region-btn.active {
    background: var(--color-primary-dark);
    color: #FFFFFF;
  }

  .db-dna-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    gap: 6px;
    padding: 8px 14px;
    border-radius: var(--radius-md);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--color-forest-dark);
    border: 1px solid rgba(19, 75, 53, 0.25);
    background: #FFFFFF;
    text-decoration: none;
    transition: var(--transition-smooth);
  }

  @media (min-width: 768px) {
    .db-filter-buttons {
      gap: 6px;
    }
    .db-region-btn,
    .db-dna-toggle {
      min-height: 36px;
      padding: 7px 14px;
    }
  }

  .db-dna-toggle.active {
    background: var(--color-forest);
    color: #FFFFFF;
    border-color: var(--color-forest);
  }

  /* Result Stats Bar */
  .db-result-info-bar {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 8px 16px;
    margin: 24px 0 18px;
    font-size: 13.5px;
    color: var(--color-text-muted);
  }

  .db-result-info-bar strong {
    color: var(--color-forest-dark);
    font-weight: 700;
  }

  /* Plant Cards Grid */
  .db-plant-grid {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    gap: 20px;
  }

  @media (min-width: 640px) {
    .db-plant-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }
  }

  @media (min-width: 900px) {
    .db-plant-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  @media (min-width: 1200px) {
    .db-plant-grid {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  .db-plant-card {
    background: #FFFFFF;
    border-radius: var(--radius-lg);
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.06);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    display: flex;
    flex-direction: column;
    transition: var(--transition-smooth);
    position: relative;
    cursor: pointer;
    text-decoration: none !important;
    color: inherit !important;
  }

  .db-plant-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 28px -6px rgba(0, 0, 0, 0.09);
    border-color: rgba(19, 75, 53, 0.2);
  }

  .db-card-media {
    position: relative;
    height: 190px;
    background: #F2EFE9;
    overflow: hidden;
  }

  .db-card-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .db-card-no-img {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #F4F2EC 0%, #E8E4DB 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: var(--color-forest-muted, #4E6557);
    font-size: 11.5px;
    font-weight: 600;
  }

  .db-card-no-img svg {
    color: var(--color-sage, #789280);
    opacity: 0.85;
  }

  .db-plant-card:hover .db-card-media img {
    transform: scale(1.05);
  }

  .db-card-badge-top {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(8, 43, 30, 0.88);
    backdrop-filter: blur(4px);
    color: #FFFFFF;
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: 0.05em;
    padding: 3.5px 10px;
    border-radius: var(--radius-full);
    text-transform: uppercase;
  }

  .db-card-dna-pill {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(19, 75, 53, 0.92);
    backdrop-filter: blur(4px);
    color: #FFFFFF;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: var(--radius-sm);
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .db-card-body {
    padding: 18px 18px 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .db-card-meta-row {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--color-text-muted);
    font-weight: 600;
    margin-bottom: 6px;
  }

  .db-card-title {
    font-family: var(--font-serif);
    font-size: 18px;
    font-weight: 600;
    color: var(--color-forest-muted);
    line-height: 1.3;
    margin-bottom: 3px;
  }

  .db-card-scientific {
    font-size: 12px;
    font-style: italic;
    color: var(--color-forest);
    margin-bottom: 12px;
  }

  .db-card-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: auto;
    margin-bottom: 14px;
  }

  .db-tag-pill {
    font-size: 10.5px;
    padding: 3px 8px;
    background: var(--color-bg-neutral);
    border-radius: 4px;
    color: var(--color-text-body);
    font-weight: 500;
  }

  .db-card-btn {
    width: 100%;
    min-height: 44px;
    padding: 10px 12px;
    background: var(--color-bg-light);
    border: 1px solid rgba(19, 75, 53, 0.15);
    border-radius: var(--radius-md);
    color: var(--color-primary-dark);
    font-size: 12.5px;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: var(--transition-smooth);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }

  .db-plant-card:hover .db-card-btn {
    background: var(--color-primary-dark);
    color: #FFFFFF;
    border-color: var(--color-primary-dark);
  }

  /* Empty State */
  .db-empty-box {
    background: #FFFFFF;
    border-radius: var(--radius-xl);
    padding: 60px 24px;
    text-align: center;
    border: 1px dashed rgba(0,0,0,0.12);
    margin-top: 20px;
  }

  .db-empty-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    background: rgba(19, 75, 53, 0.08);
    color: var(--color-forest);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* Custom Pagination (Image 2 style) */
  .db-pagination-wrap {
    margin-top: 48px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .custom-pagination {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: transparent;
    padding: 0;
    flex-wrap: wrap;
    justify-content: center;
  }

  .custom-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 12px;
    background: #FFFFFF;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    color: #3b82f6;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.15s ease;
    user-select: none;
    line-height: 1;
  }

  @media (min-width: 768px) {
    .custom-page-btn {
      min-width: 38px;
      height: 38px;
      padding: 0 10px;
    }
  }

  .custom-page-btn:hover:not(.disabled):not(.active) {
    background: #f8fafc;
    border-color: #93c5fd;
    color: #1d4ed8;
  }

  .custom-page-btn.active {
    background: #3b82f6;
    color: #FFFFFF;
    border-color: #3b82f6;
    font-weight: 600;
    cursor: default;
  }

  .custom-page-btn.disabled {
    color: #9ca3af;
    background: #FFFFFF;
    border-color: #e5e7eb;
    cursor: not-allowed;
    opacity: 0.65;
  }

  .custom-page-dots {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 24px;
    height: 36px;
    color: #9ca3af;
    font-weight: 600;
  }

  .goto-page-box {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-left: 4px;
    margin-top: 6px;
  }

  @media (min-width: 640px) {
    .goto-page-box {
      margin-left: 10px;
      margin-top: 0;
    }
  }

  .goto-page-label {
    font-size: 14px;
    color: #374151;
    font-weight: 400;
    margin: 0;
  }

  .goto-page-select {
    height: 44px;
    padding: 0 28px 0 12px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    background: #FFFFFF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%233b82f6' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 7px center;
    background-size: 13px;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    color: #3b82f6;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
  }

  @media (min-width: 768px) {
    .goto-page-select {
      height: 38px;
    }
  }

  .goto-page-select:focus, .goto-page-select:hover {
    border-color: #3b82f6;
  }

  /* Morphology Modal */
  .morphology-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(2, 13, 7, 0.72);
    backdrop-filter: blur(8px);
    z-index: 1000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 12px;
  }

  @media (min-width: 640px) {
    .morphology-modal-overlay {
      padding: 20px;
    }
  }

  .morphology-modal-overlay.open {
    display: flex;
    animation: modalFadeIn 0.25s ease forwards;
  }

  @keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.98); }
    to { opacity: 1; transform: scale(1); }
  }

  .morphology-modal-card {
    background: #FFFFFF;
    border-radius: var(--radius-xl);
    max-width: 820px;
    width: 100%;
    max-height: 92dvh;
    overflow-y: auto;
    position: relative;
    box-shadow: 0 24px 64px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.15);
  }

  .modal-close-icon {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(0, 0, 0, 0.08);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: var(--color-text-main);
    transition: var(--transition-smooth);
    z-index: 5;
  }

  .modal-close-icon:hover {
    background: var(--color-terracotta);
    color: #FFFFFF;
  }

  .modal-content-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    padding: 20px;
  }

  @media (min-width: 768px) {
    .modal-content-grid {
      grid-template-columns: 320px 1fr;
      gap: 24px;
      padding: 32px;
    }
  }

  .modal-img-col img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: var(--radius-lg);
    background: #F2EFE9;
    box-shadow: var(--shadow-subtle);
  }

  @media (min-width: 768px) {
    .modal-img-col img {
      height: 280px;
    }
  }

  .modal-dna-box {
    margin-top: 16px;
    background: #082B1E;
    color: #A3E635;
    border-radius: var(--radius-md);
    padding: 14px;
    font-family: monospace;
    font-size: 11.5px;
    line-height: 1.5;
    word-break: break-all;
    max-height: 160px;
    overflow-y: auto;
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .modal-specs-table {
    width: 100%;
    border-collapse: collapse;
    margin: 16px 0;
    font-size: 13px;
  }

  .modal-specs-table tr {
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
  }

  .modal-specs-table td {
    padding: 8px 10px;
    overflow-wrap: break-word;
    word-break: break-word;
  }

  .modal-specs-table td:first-child {
    font-weight: 600;
    color: var(--color-forest-dark);
    width: 40%;
    background: var(--color-bg-neutral);
    border-radius: 4px;
  }

  .modal-specs-table td:last-child {
    color: var(--color-text-main);
    font-weight: 500;
  }
</style>
@endpush

@section('content')
<div class="db-page">
  
  <!-- Hero Section (Judul Database) -->
  <section class="db-hero">
    <div class="container">
      
      <!-- Breadcrumb & Back to Home -->
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <a href="{{ route('home') }}#jelajahi" style="display: inline-flex; align-items: center; min-height: 44px; gap: 7px; font-size: 13px; font-weight: 600; color: var(--color-forest-dark); text-decoration: none; background: #FFFFFF; padding: 8px 16px; border-radius: var(--radius-full); border: 1px solid rgba(0, 0, 0, 0.08); box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03); transition: var(--transition-smooth);">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
          <span>Kembali</span>
        </a>
        <div class="tag-badge" style="margin-left: auto;">
          <span class="dot dot-green"></span>
          <span>HERBARIUM & TAKSONOMI DIGITAL</span>
        </div>
      </div>

      <div class="db-hero-header">
        <div class="db-hero-title-box">
          <h1 class="section-title" style="margin-bottom: 10px;">Database Tumbuhan Akuatik</h1>
          <p class="section-subtitle">
            Inventarisasi flora perairan tawar Indonesia yang mencakup data botani, tipe substrat, morfologi komparatif daun, dan sekuens DNA terverifikasi.
          </p>
        </div>

        <!-- Regional Quick Counters -->
        <div class="db-stat-chips">
          <a href="{{ route('species.index', ['region' => 'all']) }}" class="db-stat-chip {{ $selectedRegion === 'all' ? 'active' : '' }}">
            <span>Semua Spesies</span>
            <span class="chip-count">{{ $countTotal }}</span>
          </a>
          @if($regionVisibility['kalimantan'] ?? true)
          <a href="{{ route('species.index', ['region' => 'kalimantan']) }}" class="db-stat-chip {{ $selectedRegion === 'kalimantan' ? 'active' : '' }}">
            <span>Kalimantan</span>
            <span class="chip-count">{{ $countKalimantan }}</span>
          </a>
          @endif
          @if($regionVisibility['sulawesi'] ?? true)
          <a href="{{ route('species.index', ['region' => 'sulawesi']) }}" class="db-stat-chip {{ $selectedRegion === 'sulawesi' ? 'active' : '' }}">
            <span>Sulawesi</span>
            <span class="chip-count">{{ $countSulawesi }}</span>
          </a>
          @endif
          @if($regionVisibility['dunia'] ?? true)
          <a href="{{ route('species.index', ['region' => 'dunia']) }}" class="db-stat-chip {{ $selectedRegion === 'dunia' ? 'active' : '' }}">
            <span>Dunia</span>
            <span class="chip-count">{{ $countKomersial }}</span>
          </a>
          @endif
          @if($regionVisibility['gulma'] ?? true)
          <a href="{{ route('species.index', ['region' => 'gulma']) }}" class="db-stat-chip {{ $selectedRegion === 'gulma' ? 'active' : '' }}">
            <span>Gulma</span>
            <span class="chip-count">{{ $countGulma ?? 0 }}</span>
          </a>
          @endif
        </div>
      </div>

    </div>
  </section>

  <!-- Filter & Search Controls Bar -->
  <div class="container">
    <div class="db-controls-card">
      <div class="db-controls-row">
        
        <!-- Search Form -->
        <form method="GET" action="{{ route('species.index') }}" class="db-search-form">
          <input type="hidden" name="region" value="{{ $selectedRegion }}">
          @if($hasDna) <input type="hidden" name="has_dna" value="1"> @endif
          
          <div class="db-search-input-box">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" name="search" value="{{ $search }}" class="db-search-input" placeholder="Cari nama daun, spesies, atau famili...">
            @if(!empty($search))
              <a href="{{ route('species.index', ['region' => $selectedRegion]) }}" style="color: var(--color-text-muted); margin-right: 8px; text-decoration: none; font-size: 16px;" title="Reset pencarian">&times;</a>
            @endif
            <button type="submit" class="db-search-btn">Cari</button>
          </div>
        </form>

        <!-- Region Buttons Filter -->
        <div class="db-filter-buttons">
          <a href="{{ route('species.index', array_merge(request()->query(), ['region' => 'all'])) }}" class="db-region-btn {{ $selectedRegion === 'all' ? 'active' : '' }}">Semua Wilayah</a>
          @if($regionVisibility['kalimantan'] ?? true)
          <a href="{{ route('species.index', array_merge(request()->query(), ['region' => 'kalimantan'])) }}" class="db-region-btn {{ $selectedRegion === 'kalimantan' ? 'active' : '' }}">Kalimantan</a>
          @endif
          @if($regionVisibility['sulawesi'] ?? true)
          <a href="{{ route('species.index', array_merge(request()->query(), ['region' => 'sulawesi'])) }}" class="db-region-btn {{ $selectedRegion === 'sulawesi' ? 'active' : '' }}">Sulawesi</a>
          @endif
          @if($regionVisibility['dunia'] ?? true)
          <a href="{{ route('species.index', array_merge(request()->query(), ['region' => 'dunia'])) }}" class="db-region-btn {{ $selectedRegion === 'dunia' ? 'active' : '' }}">Dunia</a>
          @endif
          @if($regionVisibility['gulma'] ?? true)
          <a href="{{ route('species.index', array_merge(request()->query(), ['region' => 'gulma'])) }}" class="db-region-btn {{ $selectedRegion === 'gulma' ? 'active' : '' }}">Gulma</a>
          @endif

          <!-- DNA Toggle Filter -->
          <a href="{{ route('species.index', array_merge(request()->query(), ['has_dna' => $hasDna ? 0 : 1])) }}" class="db-dna-toggle {{ $hasDna ? 'active' : '' }}" title="Hanya tampilkan spesimen dengan sekuens DNA">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 15c6.667-6 13.333 0 20-6"/><path d="M9 22c1.798-1.998 2.518-3.995 2.807-5.993"/><path d="M15 2c-1.798 1.998-2.518 3.995-2.807 5.993"/></svg>
            <span>Data DNA</span>
          </a>
        </div>

      </div>
    </div>

    <!-- Info Counter -->
    <div class="db-result-info-bar">
      <div>
        @if(!empty($search))
          Hasil pencarian untuk "<strong>{{ $search }}</strong>": ditemukan <strong>{{ $paginator->total() }}</strong> spesimen
        @else
          Menampilkan <strong>{{ $paginator->total() }}</strong> koleksi spesimen tumbuhan akuatik
          @if($selectedRegion !== 'all')
            wilayah <strong>{{ ucfirst($selectedRegion) }}</strong>
          @endif
        @endif
      </div>
      <div>
        Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
      </div>
    </div>

    <!-- Cards Grid -->
    @if($paginator->count() > 0)
      <div class="db-plant-grid">
        @foreach($paginator as $item)
          @php $isModalItem = !empty($item['is_modal']); @endphp
          @if($isModalItem)
            <div class="db-plant-card" role="button" tabindex="0" data-plant="{{ json_encode($item) }}" onclick="openPlantModal(JSON.parse(this.dataset.plant))" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openPlantModal(JSON.parse(this.dataset.plant));}" title="Lihat detail {{ $item['name'] }}">
          @else
            <a href="{{ $item['detail_url'] }}" class="db-plant-card" title="Buka lembar spesimen {{ $item['name'] }} di luar portal">
          @endif
            
            <div class="db-card-media">
              @if(!empty($item['image']))
                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                <div class="db-card-no-img" style="display: none;">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                  <span>Foto Belum Tersedia</span>
                </div>
              @else
                <div class="db-card-no-img">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                  <span>Foto Belum Tersedia</span>
                </div>
              @endif
              <span class="db-card-badge-top">{{ $item['badge'] }}</span>
              @if($item['has_dna'])
                <span class="db-card-dna-pill">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 15c6.667-6 13.333 0 20-6"/><path d="M9 22c1.798-1.998 2.518-3.995 2.807-5.993"/></svg>
                  DNA {{ $item['dna_length'] ?? '' }}
                </span>
              @endif
            </div>

            <div class="db-card-body">
              <div class="db-card-meta-row">
                <span>{{ $item['family'] }}</span>
                <span>{{ $item['region_label'] }}</span>
              </div>

              <h3 class="db-card-title">{{ $item['name'] }}</h3>
              <div class="db-card-scientific">{{ $item['scientific_name'] }}</div>

              <div class="db-card-tags">
                @if(!empty($item['panjang']))
                  <span class="db-tag-pill">P: {{ $item['panjang'] }} cm</span>
                @endif
                @if(!empty($item['lebar']))
                  <span class="db-tag-pill">L: {{ $item['lebar'] }} cm</span>
                @endif
                @if(!empty($item['warna_tua']))
                  <span class="db-tag-pill">Warna: #{{ $item['warna_tua'] }}</span>
                @endif
                @if(!empty($item['habitat']))
                  <span class="db-tag-pill">{{ Str::limit($item['habitat'], 24) }}</span>
                @endif
              </div>

              <span class="db-card-btn">
                <span>{{ ($item['type'] ?? '') === 'gulma' ? 'Lihat Detail Gulma' : 'Buka Lembar Morfologi' }}</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
              </span>
            </div>

          @if($isModalItem)
            </div>
          @else
            </a>
          @endif
        @endforeach
      </div>

      <!-- Pagination Sesuai Tampilan Target -->
      @if($paginator->hasPages())
        <div class="db-pagination-wrap">
          <div class="custom-pagination">

            {{-- Tombol « (Halaman Sebelumnya) --}}
            @if($paginator->onFirstPage())
              <span class="custom-page-btn disabled" aria-disabled="true">&laquo;</span>
            @else
              <a href="{{ $paginator->previousPageUrl() }}" class="custom-page-btn" rel="prev" title="Halaman Sebelumnya">&laquo;</a>
            @endif

            {{-- 3 Nomor Halaman di Sekitar Halaman Aktif --}}
            @php
              $currentPage = $paginator->currentPage();
              $lastPage = $paginator->lastPage();

              if ($lastPage <= 3) {
                $start = 1;
                $end = $lastPage;
              } else {
                if ($currentPage <= 2) {
                  $start = 1;
                  $end = 3;
                } elseif ($currentPage >= $lastPage - 1) {
                  $start = $lastPage - 2;
                  $end = $lastPage;
                } else {
                  $start = $currentPage - 1;
                  $end = $currentPage + 1;
                }
              }
            @endphp

            @for($p = $start; $p <= $end; $p++)
              @if($p == $currentPage)
                <span class="custom-page-btn active" aria-current="page">{{ $p }}</span>
              @else
                <a href="{{ $paginator->url($p) }}" class="custom-page-btn">{{ $p }}</a>
              @endif
            @endfor

            {{-- Tombol » (Halaman Selanjutnya) --}}
            @if($paginator->hasMorePages())
              <a href="{{ $paginator->nextPageUrl() }}" class="custom-page-btn" rel="next" title="Halaman Selanjutnya">&raquo;</a>
            @else
              <span class="custom-page-btn disabled" aria-disabled="true">&raquo;</span>
            @endif

            {{-- Dropdown Go to page --}}
            <div class="goto-page-box">
              <label for="gotoPageSelect" class="goto-page-label">Go to page:</label>
              <select id="gotoPageSelect" class="goto-page-select" onchange="if(this.value) window.location.href=this.value;">
                @for($opt = 1; $opt <= $lastPage; $opt++)
                  <option value="{{ $paginator->url($opt) }}" {{ $opt == $currentPage ? 'selected' : '' }}>
                    {{ $opt }}
                  </option>
                @endfor
              </select>
            </div>

          </div>
        </div>
      @endif

    @else
      <div class="db-empty-box">
        <div class="db-empty-icon">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
        </div>
        <h3 style="font-family: var(--font-serif); font-size: 22px; color: var(--color-forest-dark); margin-bottom: 8px;">Tidak Ada Spesimen Ditemukan</h3>
        <p style="color: var(--color-text-muted); font-size: 14px; max-width: 440px; margin: 0 auto 20px;">
          Tidak ada data yang cocok dengan kriteria pencarian Anda. Coba gunakan kata kunci lain atau reset filter wilayah.
        </p>
        <a href="{{ route('species.index') }}" class="btn-hero-primary" style="display: inline-block;">Reset Semua Filter</a>
      </div>
    @endif

  </div>
</div>

<!-- Interactive Morphology Detail Modal -->
<div class="morphology-modal-overlay" id="morphologyModal" onclick="closePlantModalOnBackdrop(event)">
  <div class="morphology-modal-card">
    <button class="modal-close-icon" onclick="closePlantModal()" aria-label="Tutup modal">&times;</button>
    
    <div class="modal-content-grid">
      <!-- Media & DNA Column -->
      <div class="modal-img-col">
        <img id="modalPlantImg" src="" alt="">
        
        <div id="modalDnaSection" style="display: none; margin-top: 18px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
            <span style="font-size: 12px; font-weight: 700; color: var(--color-forest-dark); display: inline-flex; align-items: center; gap: 5px;">
              🧬 Sekuens DNA (<span id="modalDnaLen"></span>)
            </span>
            <button onclick="copyDna()" style="padding: 3px 8px; font-size: 11px; border-radius: 4px; background: var(--color-forest); color: #fff; border: none; cursor: pointer;">Salin</button>
          </div>
          <div class="modal-dna-box" id="modalDnaText"></div>
        </div>
      </div>

      <!-- Morphology Narrative & Table -->
      <div>
        <div class="tag-badge" id="modalPlantBadge" style="margin-bottom: 8px;">ENDEMIK</div>
        <h2 id="modalPlantName" style="font-family: var(--font-serif); font-size: 26px; color: var(--color-forest-dark); margin-bottom: 2px;"></h2>
        <div id="modalPlantScientific" style="font-size: 14px; font-style: italic; color: var(--color-forest); margin-bottom: 14px;"></div>
        
        <p id="modalPlantHabitat" style="font-size: 13px; color: var(--color-text-body); line-height: 1.5; margin-bottom: 16px; background: var(--color-bg-light); padding: 10px 14px; border-radius: var(--radius-md); border-left: 3px solid var(--color-forest);"></p>
        <div id="modalPlantDesc" style="display: none; font-size: 13.5px; color: var(--color-text-body); line-height: 1.65; margin-bottom: 16px;"></div>

        <h4 style="font-size: 13.5px; font-weight: 700; color: var(--color-forest-dark); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
          Karakteristik & Morfologi Botani
        </h4>
        <table class="modal-specs-table" id="modalSpecsTable">
          <!-- Populated by JS -->
        </table>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  let currentDnaSeq = '';

  function openPlantModal(item) {
    document.getElementById('modalPlantName').innerText = item.name;
    document.getElementById('modalPlantScientific').innerText = item.scientific_name;
    document.getElementById('modalPlantBadge').innerText = item.badge;
    document.getElementById('modalPlantImg').src = item.image;
    document.getElementById('modalPlantHabitat').innerHTML = '<strong>Habitat / Distribusi:</strong> ' + (item.habitat || 'Perairan tawar Nusantara.');
    const descBox = document.getElementById('modalPlantDesc');
    if (descBox) {
      if (item.description && item.description.trim() !== '') {
        descBox.innerHTML = item.description;
        descBox.style.display = 'block';
      } else {
        descBox.innerHTML = '';
        descBox.style.display = 'none';
      }
    }

    // Populate Morphology Table safely without DOM XSS
    const table = document.getElementById('modalSpecsTable');
    table.innerHTML = '';
    if (item.morphology) {
      for (const [key, val] of Object.entries(item.morphology)) {
        const tr = document.createElement('tr');
        const tdKey = document.createElement('td');
        tdKey.textContent = key;
        const tdVal = document.createElement('td');
        tdVal.textContent = val;
        tr.appendChild(tdKey);
        tr.appendChild(tdVal);
        table.appendChild(tr);
      }
    }

    // Populate DNA Section
    const dnaSec = document.getElementById('modalDnaSection');
    if (item.has_dna && item.dna_sequence) {
      dnaSec.style.display = 'block';
      document.getElementById('modalDnaLen').innerText = item.dna_length || (item.dna_sequence.length + ' bp');
      document.getElementById('modalDnaText').innerText = item.dna_sequence;
      currentDnaSeq = item.dna_sequence;
    } else {
      dnaSec.style.display = 'none';
      currentDnaSeq = '';
    }

    const modal = document.getElementById('morphologyModal');
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closePlantModal() {
    const modal = document.getElementById('morphologyModal');
    modal.classList.remove('open');
    document.body.style.overflow = '';
  }

  function closePlantModalOnBackdrop(e) {
    if (e.target.id === 'morphologyModal') {
      closePlantModal();
    }
  }

  function copyDna() {
    if (currentDnaSeq) {
      navigator.clipboard.writeText(currentDnaSeq).then(() => {
        alert('Sekuens DNA berhasil disalin ke clipboard!');
      });
    }
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePlantModal();
  });
</script>
@endpush

@endsection
