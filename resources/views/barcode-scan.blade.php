<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Barcode Scanner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  {{-- ZXing Barcode Scanner CDN --}}
  <script type="module">
    import {
      BrowserMultiFormatReader
    } from 'https://cdn.jsdelivr.net/npm/@zxing/browser@0.0.10/+esm';

    const codeReader = new BrowserMultiFormatReader();

    window.addEventListener('DOMContentLoaded', () => {
      const videoElement = document.getElementById('video');
      const barcodeInput = document.getElementById('barcode');

      codeReader.decodeFromVideoDevice(null, videoElement, (result, err) => {
        if (result) {
          barcodeInput.value = result.getText();
        }
      });
    });
  </script>

  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    video {
      width: 100%;
      max-width: 400px;
      height: auto;
      border: 2px solid #ccc;
      border-radius: 10px;
    }

    input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-top: 15px;
      font-size: 18px;
    }

    button {
      padding: 10px 20px;
      font-size: 16px;
      margin-top: 10px;
    }

    .success {
      color: green;
      margin-top: 15px;
    }
  </style>
</head>

<body>

  <h2>Scan Barcode (1D or 2D)</h2>

  <video id="video"></video>

  <form method="POST" action="{{ route('barcode.store') }}">
    @csrf
    <input type="text" name="barcode" id="barcode" placeholder="Scanned barcode will appear here" readonly>
    <button type="submit">Submit Barcode</button>
  </form>

  @if(session('success'))
  <div class="success">{{ session('success') }}</div>
  @endif

</body>

</html>