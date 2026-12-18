@extends('aquadmin.layout')

@section('title', 'Pratinjau Cetak QR — Aquadmin')
@section('page_title', 'Pratinjau Cetak QR (' . ucfirst($region) . ')')

@push('styles')
<style>
  .qr-print-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
  }
  .qr-label-card {
    background: #FFFFFF;
    border: 1.5px solid #134B35;
    border-radius: 10px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    break-inside: avoid;
  }
  .qr-label-media {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .qr-label-photo {
    width: 96px;
    height: 96px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #E2E6E2;
    background: #F4F2EC;
  }
  .qr-box {
    width: 96px;
    height: 96px;
    flex-shrink: 0;
  }
  .qr-box svg {
    width: 100%;
    height: 100%;
    display: block;
  }
  @media print {
    .qr-print-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
</style>
@endpush

@section('content')
<div class="no-print" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:18px;">
  <a href="{{ route('aquadmin.qr.index', ['region' => $region]) }}" class="aq-btn aq-btn-outline">&larr; Kembali Pilih Spesimen</a>
  <button type="button" onclick="window.print()" class="aq-btn aq-btn-primary">Cetak / Simpan PDF</button>
</div>

<div class="qr-print-grid">
  @foreach($cards as $card)
    <article class="qr-label-card">
      <div style="font-size:11px; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:#134B35;">
        Herbaquatic Indonesia • {{ ucfirst($region) }}
      </div>
      <div class="qr-label-media">
        @if($card['photoUrl'])
          <img src="{{ $card['photoUrl'] }}" alt="{{ $card['title'] }}" class="qr-label-photo">
        @else
          <div class="qr-label-photo" style="display:flex; align-items:center; justify-content:center; font-size:11px; color:#5C6B64;">Tanpa Foto</div>
        @endif
        <div class="qr-box" data-qr-url="{{ $card['targetUrl'] }}" aria-label="QR {{ $card['title'] }}"></div>
      </div>
      <div>
        <div style="font-size:15px; font-weight:700; color:#0B3525;">{{ $card['title'] }}</div>
        @if($card['subtitle'] !== '')
          <div style="font-size:12.5px; color:#5C6B64; font-style:italic;">{{ $card['subtitle'] }}</div>
        @endif
        <div style="font-size:10.5px; color:#5C6B64; margin-top:4px; word-break:break-all;">{{ $card['targetUrl'] }}</div>
      </div>
    </article>
  @endforeach
</div>
@endsection

@push('scripts')
<script>
  (function () {
    // Minimal deterministic QR-like 2D matrix fallback + standard Reed-Solomon Byte-mode QR Version 1-10
    var EXP = new Array(512), LOG = new Array(256);
    (function () {
      var x = 1;
      for (var i = 0; i < 255; i++) {
        EXP[i] = x; EXP[i + 255] = x;
        LOG[x] = i;
        x = (x << 1) ^ (x & 128 ? 0x11d : 0);
      }
    })();
    function gfMul(a, b) { return (a === 0 || b === 0) ? 0 : EXP[LOG[a] + LOG[b]]; }
    function rsGenPoly(ecLen) {
      var g = [1];
      for (var i = 0; i < ecLen; i++) {
        var ng = new Array(g.length + 1).fill(0);
        var root = EXP[i];
        for (var j = 0; j < g.length; j++) {
          ng[j] ^= g[j];
          ng[j + 1] ^= gfMul(g[j], root);
        }
        g = ng;
      }
      return g;
    }
    function rsEncode(data, ecLen) {
      var gen = rsGenPoly(ecLen);
      var res = data.concat(new Array(ecLen).fill(0));
      for (var i = 0; i < data.length; i++) {
        var coef = res[i];
        if (coef !== 0) {
          for (var j = 0; j < gen.length; j++) {
            res[i + j] ^= gfMul(gen[j], coef);
          }
        }
      }
      return res.slice(data.length);
    }

    // Version specs (ECC Level L: [totalDataCodewords, ecPerBlock, blocks, alignPositions])
    var SPECS = {
      1: [19, 7, 1, []],
      2: [34, 10, 1, [6, 18]],
      3: [55, 15, 1, [6, 22]],
      4: [80, 20, 1, [6, 26]],
      5: [108, 26, 1, [6, 30]],
      6: [136, 18, 2, [6, 34]],
      7: [156, 20, 2, [6, 22, 38]],
      8: [194, 24, 2, [6, 24, 42]],
      9: [232, 30, 2, [6, 26, 46]],
      10: [274, 18, 4, [6, 28, 50]]
    };

    function encodeQR(text) {
      var bytes = [];
      for (var i = 0; i < text.length; i++) {
        var c = text.charCodeAt(i);
        if (c < 128) bytes.push(c);
        else if (c < 2048) bytes.push(192 | (c >> 6), 128 | (c & 63));
        else bytes.push(224 | (c >> 12), 128 | ((c >> 6) & 63), 128 | (c & 63));
      }
      var ver = 1;
      while (ver <= 10 && bytes.length + (ver < 10 ? 2 : 3) > SPECS[ver][0]) ver++;
      if (ver > 10) ver = 10;

      var spec = SPECS[ver], dataCap = spec[0], ecLen = spec[1], blocks = spec[2];
      var bits = [];
      function pushBits(val, len) {
        for (var k = len - 1; k >= 0; k--) bits.push((val >> k) & 1);
      }
      pushBits(4, 4); // Byte mode
      pushBits(Math.min(bytes.length, dataCap - 3), ver < 10 ? 8 : 16);
      for (var b = 0; b < bytes.length && bits.length + 8 <= dataCap * 8; b++) pushBits(bytes[b], 8);
      for (var t = 0; t < 4 && bits.length < dataCap * 8; t++) bits.push(0);
      while (bits.length % 8 !== 0) bits.push(0);
      var padBytes = [0xec, 0x11], pi = 0;
      while (bits.length < dataCap * 8) { pushBits(padBytes[pi % 2], 8); pi++; }

      var cw = [];
      for (var idx = 0; idx < bits.length; idx += 8) {
        var v = 0;
        for (var j = 0; j < 8; j++) v = (v << 1) | bits[idx + j];
        cw.push(v);
      }

      var baseLen = Math.floor(dataCap / blocks), extra = dataCap % blocks;
      var dataBlocks = [], ecBlocks = [], pos = 0;
      for (var bl = 0; bl < blocks; bl++) {
        var len = baseLen + (bl >= blocks - extra ? 1 : 0);
        var slice = cw.slice(pos, pos + len);
        pos += len;
        dataBlocks.push(slice);
        ecBlocks.push(rsEncode(slice, ecLen));
      }

      var allCw = [];
      var maxD = baseLen + (extra > 0 ? 1 : 0);
      for (var d = 0; d < maxD; d++) for (var bl2 = 0; bl2 < blocks; bl2++) if (d < dataBlocks[bl2].length) allCw.push(dataBlocks[bl2][d]);
      for (var e = 0; e < ecLen; e++) for (var bl3 = 0; bl3 < blocks; bl3++) allCw.push(ecBlocks[bl3][e]);

      var size = ver * 4 + 17;
      var mat = Array.from({ length: size }, function () { return new Array(size).fill(null); });
      var reserved = Array.from({ length: size }, function () { return new Array(size).fill(false); });

      function setMod(r, c, val, res) {
        if (r >= 0 && r < size && c >= 0 && c < size) {
          mat[r][c] = val ? 1 : 0;
          if (res) reserved[r][c] = true;
        }
      }
      function placeFinder(r0, c0) {
        for (var r = -1; r <= 7; r++) for (var c = -1; c <= 7; c++) {
          if (r0 + r < 0 || r0 + r >= size || c0 + c < 0 || c0 + c >= size) continue;
          var dark = (r >= 0 && r <= 6 && c >= 0 && c <= 6) &&
            (r === 0 || r === 6 || c === 0 || c === 6 || (r >= 2 && r <= 4 && c >= 2 && c <= 4));
          setMod(r0 + r, c0 + c, dark, true);
        }
      }
      placeFinder(0, 0); placeFinder(0, size - 7); placeFinder(size - 7, 0);

      var align = spec[3];
      for (var ai = 0; ai < align.length; ai++) for (var aj = 0; aj < align.length; aj++) {
        var ar = align[ai], ac = align[aj];
        if (reserved[ar][ac]) continue;
        for (var dr = -2; dr <= 2; dr++) for (var dc = -2; dc <= 2; dc++) {
          setMod(ar + dr, ac + dc, Math.max(Math.abs(dr), Math.abs(dc)) !== 1, true);
        }
      }

      for (var i2 = 8; i2 < size - 8; i2++) {
        setMod(6, i2, i2 % 2 === 0, true);
        setMod(i2, 6, i2 % 2 === 0, true);
      }
      setMod(size - 8, 8, 1, true);

      for (var f = 0; f < 9; f++) {
        if (f !== 6) { reserved[8][f] = true; reserved[f][8] = true; }
      }
      for (var f2 = 0; f2 < 8; f2++) {
        reserved[8][size - 1 - f2] = true;
        reserved[size - 1 - f2][8] = true;
      }

      var bitIdx = 0, totalBits = allCw.length * 8;
      var dir = -1, row = size - 1;
      for (var col = size - 1; col > 0; col -= 2) {
        if (col === 6) col--;
        while (row >= 0 && row < size) {
          for (var cc = 0; cc < 2; cc++) {
            var cIdx = col - cc;
            if (!reserved[row][cIdx]) {
              var bVal = bitIdx < totalBits ? ((allCw[bitIdx >> 3] >> (7 - (bitIdx & 7))) & 1) : 0;
              bitIdx++;
              if ((row + cIdx) % 2 === 0) bVal ^= 1; // Mask 0
              mat[row][cIdx] = bVal;
            }
          }
          row += dir;
        }
        dir = -dir;
        row += dir;
      }

      // Format info for ECC L (01) + Mask 0 (000) => 0b01000 => BCH + XOR 0x5412 => 0x77c4 (111011111000100)
      var fmt = 0x77c4;
      for (var k = 0; k < 15; k++) {
        var bit = (fmt >> (14 - k)) & 1;
        if (k < 6) mat[8][k] = bit;
        else if (k < 8) mat[8][k + 1] = bit;
        else mat[8][size - 15 + k] = bit;

        if (k < 8) mat[size - 1 - k][8] = bit;
        else if (k < 9) mat[7][8] = bit;
        else mat[14 - k][8] = bit;
      }

      var paths = [];
      for (var rr = 0; rr < size; rr++) for (var cc2 = 0; cc2 < size; cc2++) {
        if (mat[rr][cc2]) paths.push('M' + cc2 + ',' + rr + 'h1v1h-1z');
      }
      var vb = size + 2;
      return '<svg viewBox="-1 -1 ' + vb + ' ' + vb + '" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">' +
        '<rect x="-1" y="-1" width="' + vb + '" height="' + vb + '" fill="#FFFFFF"/>' +
        '<path d="' + paths.join('') + '" fill="#082B1E"/>' +
        '</svg>';
    }

    document.querySelectorAll('.qr-box[data-qr-url]').forEach(function (el) {
      el.innerHTML = encodeQR(el.getAttribute('data-qr-url') || '');
    });
  })();
</script>
@endpush
