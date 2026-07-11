@isset($pageConfigs)
{!! Helper::updatePageConfig($pageConfigs) !!}
@endisset
@php
$configData = Helper::appClasses();

/* Display elements */
$customizerHidden = ($customizerHidden ?? '');

@endphp




@extends('layouts/app_concet' )

<!-- Content -->
@section('content')

@section('styles')
  <style>
    .submit-button-container {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 1000; /* Ensure it stays above other content */
      text-align: center;
    }

    .btn-info {
      background-color: #17a2b8; /* Bootstrap info color */
      border-color: #17a2b8;
      padding: 10px 30px;
      font-size: 1.25rem; /* Larger button text */
    }

    .btn-info:hover {
      background-color: #138496; /* Darker shade on hover */
      border-color: #117a8b;
    }
    /* Screen Saver Styles */
    #screen-saver {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: #000;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      cursor: pointer;
    }

    #screen-saver-image {
      max-width: 100%;
      max-height: 80%;
      object-fit: contain;
      transition: opacity 1s ease-in-out;
    }

    #screen-saver-message {
      color: white;
      margin-top: 20px;
      font-size: 1.5rem;
      text-align: center;
      padding: 0 20px;
    }

    #content-container {
      display: none; /* Hidden by default */
    }
    /* Enhanced Base Styles */
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #e74c3c;
      --light-gray: #f8f9fa;
      --medium-gray: #e9ecef;
      --dark-gray: #495057;
      --text-color: #212529;
      --border-radius: 8px;
      --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      --hover-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
      --gradient: linear-gradient(135deg, #c097ed 0%, #819dcb 100%);
      --container-bg: rgba(255, 255, 255, 0.95);
    }


    .form-option-container {
        margin-bottom: 1rem;
        position: relative;

    }

    .option-description {
        max-height: 0;
        overflow: hidden;
        padding: 0 1rem;
        margin-top: 0;
        transition: all 0.3s ease;
        opacity: 0;
    }


    .option-description.active {
        max-height: 200px;
        margin-top: 0.75rem;
        opacity: 1;
        padding: 0 1rem 1rem;
    }


    .description-hint {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }

    .required-indicator {
        color: #e74c3c;
        margin-left: 0.25rem;
    }

    .form-option {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .form-option:hover label {
        color: #3498db;
    }
    .form-option label {
        cursor: pointer;
        margin-left: 0.75rem;
        transition: all 0.2s ease;
    }

    .form-control:checked ~ .option-description,
    .form-control:checked + label + .option-description {
        max-height: 150px;
        margin-top: 0.5rem;
        opacity: 1;
    }
    /* Outer Container Enhancements */
    #consent-container {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      color: var(--text-color);
      max-width: 1600px;
      margin: 1.5rem auto;
      padding: 3rem;
      background: var(--container-bg);
      border-radius: var(--border-radius);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(0, 0, 0, 0.12); /* More visible border */
      position: relative;
      overflow: hidden;
    }
    #consent-container::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: radial-gradient(circle at 1px 1px, rgba(0,0,0,0.03) 1px, transparent 0);
      background-size: 24px 24px;
      opacity: 0.3;
      z-index: -1;
    }

    /* Rest of your existing styles... */
    .consent-title {
      color: var(--primary-color);
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
      position: relative;
      display: inline-block;
    }


    .consent-title::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 50px;
      height: 3px;
      background: var(--secondary-color);
      border-radius: 3px;
      transition: width 0.3s ease;
    }

    .consent-description {
      color: var(--dark-gray);
      font-size: 1rem;
      line-height: 1.6;
      margin-bottom: 1.5rem;
    }

    .question-text {
      font-size: 1.15rem;
      font-weight: 600;
      margin-bottom: 1.25rem;
      color: var(--primary-color);
    }

    /* Enhanced Card Styles with Subtle Hover Effects */
    .consent-multi-section {
      background-color: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 2rem;
      margin-bottom: 2.5rem;
      transition: var(--transition);
      border: 1px solid rgba(0, 0, 0, 0.05);
      position: relative;
    }

    .consent-multi-section:hover {
      transform: translateY(-3px);
      box-shadow: var(--hover-shadow);
      border-color: var(--secondary-color);
    }

    .consent-questions-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 1.75rem;
    }

    .consent-question-card,
    .consent-single-section {
      background-color: white;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      padding: 1.5rem;
      transition: var(--transition);
      border: 1px solid rgba(0, 0, 0, 0.05);
      position: relative;
      overflow: hidden;
    }

    /* New Hover Effect - Border Highlight */
    .consent-question-card::before,
    .consent-single-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--gradient);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.3s ease;
    }

    .consent-question-card:hover,
    .consent-single-section:hover {
      transform: translateY(-5px);
      box-shadow: var(--hover-shadow);
      background-color: var(--hover-highlight);
    }

    .consent-question-card:hover::before,
    .consent-single-section:hover::before {
      transform: scaleX(1);
    }

    /* Keep original text colors */
    .consent-question-card:hover .question-text,
    .consent-single-section:hover .question-text,
    .consent-question-card:hover .consent-description,
    .consent-single-section:hover .consent-description {
      color: inherit;
    }

    /* Enhanced Form Elements */
    .form-control {
      margin-right: 0.75rem;
      cursor: pointer;
      transition: var(--transition);
    }

    .form-option {
      margin-bottom: 0.85rem;
      display: flex;
      align-items: center;
      transition: var(--transition);
    }

    .consent-question-card:hover .form-option,
    .consent-single-section:hover .form-option {
      transform: translateX(3px);
    }

    .form-option label {
      cursor: pointer;
      margin-left: 0.75rem;
      transition: var(--transition);
    }

    .text-response {
      width: 100%;
      padding: 0.85rem;
      border: 1px solid var(--medium-gray);
      border-radius: var(--border-radius);
      transition: var(--transition);
      background-color: white;
    }

    .text-response:focus {
      border-color: var(--secondary-color);
      outline: none;
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
      transform: scale(1.01);
    }

    /* Checkbox and Radio Custom Styling */
    input[type="checkbox"],
    input[type="radio"] {
      -webkit-appearance: none;
      -moz-appearance: none;
      appearance: none;
      width: 18px;
      height: 18px;
      border: 2px solid var(--medium-gray);
      border-radius: 3px;
      outline: none;
      transition: var(--transition);
      position: relative;
      cursor: pointer;
    }

    input[type="radio"] {
      border-radius: 50%;
    }

    input[type="checkbox"]:checked,
    input[type="radio"]:checked {
      background-color: var(--secondary-color);
      border-color: var(--secondary-color);
    }

    input[type="checkbox"]:checked::before {
      content: '✓';
      position: absolute;
      color: white;
      font-size: 12px;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    input[type="radio"]:checked::before {
      content: '';
      position: absolute;
      width: 8px;
      height: 8px;
      background-color: white;
      border-radius: 50%;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
      #consent-container {
        padding: 1.5rem;
      }
      .consent-questions-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem; /* Optional: adds space between columns and rows */
      }


      .consent-title {
        font-size: 1.3rem;
      }

      .consent-multi-section,
      .consent-question-card,
      .consent-single-section {
        padding: 1.25rem;
      }
    }

    /* Animation for cards */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .consent-question-card,
    .consent-single-section {
      animation: fadeInUp 0.5s ease forwards;
      opacity: 0;
    }

    .consent-question-card:nth-child(1) { animation-delay: 0.1s; }
    .consent-question-card:nth-child(2) { animation-delay: 0.2s; }
    .consent-question-card:nth-child(3) { animation-delay: 0.3s; }
    .consent-single-section:nth-child(1) { animation-delay: 0.1s; }
    .consent-single-section:nth-child(2) { animation-delay: 0.2s; }
    .consent-single-section:nth-child(3) { animation-delay: 0.3s; }
  </style>

  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    #signatureCanvas {
      border: 2px solid #ccc;
      width: 100%;
      max-width: 600px;
      height: 300px;
      touch-action: none;
      background-color: #fff;
    }

    .controls {
      margin-top: 10px;
    }

    .controls button, .controls select {
      padding: 10px 15px;
      margin-right: 10px;
    }

    #signatureImage {
      margin-top: 20px;
      display: none;
    }
  </style>
@endsection
  <div id="consent-container" class="consent-container">
    {{-- Multi-question sections --}}
    @foreach ($concent as $spa)
        @php $questions = $spa['questions']; @endphp
        @if(count($questions) > 1)
            <section id="consent-multi-{{ $loop->index }}" class="consent-multi-section">
                <header class="consent-header">
                    <h2 class="consent-title">{{ $spa['title'] }}</h2>
                    <p class="consent-description">{{ $spa['description'] }}</p>
                </header>

                <div class="consent-questions-grid">
                    @foreach ($questions as $qIndex => $q)
                        <article class="consent-question-card">
                            <div class="question-content">
                                <h3 class="question-text">{{ $q['question'] }}</h3>

                                @if ($q['type'] === 'checkbox')
                                    <div class="options-group">
                                        @foreach ($q['options'] as $i => $option)
                                            <div class="form-option-container">
                                                <div class="form-option">
                                                    <input type="checkbox" class="form-control"
                                                        name="details_{{ $spa['title'] }}_{{ $qIndex }}[]"
                                                        id="checkbox_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                        value="{{ $option['name'] }}">
                                                    <label for="checkbox_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                        {{ $option['name'] }}
                                                        @if($option['required'] == 'required')
                                                        <span class="required-indicator">*</span>
                                                        @endif
                                                    </label>
                                                </div>
                                                @if($option['required'] == 'required')
                                                    <div class="option-description">
                                                        <textarea class="form-control text-response"
                                                            name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                            placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                            rows="3"></textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                @elseif ($q['type'] === 'radio')
                                    <div class="options-group">
                                        @foreach ($q['options'] as $i => $option)
                                            <div class="form-option-container">
                                                <div class="form-option">
                                                    <input type="radio" class="form-control"
                                                        name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                                        id="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                        value="{{ $option['name'] }}">
                                                    <label for="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                        {{ $option['name'] }}
                                                        @if($option['required'] == 'required')
                                                        <span class="required-indicator">*</span>
                                                        @endif
                                                    </label>
                                                </div>
                                                @if($option['required'] == 'required')
                                                    <div class="option-description">
                                                        <textarea class="form-control text-response"
                                                            name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc"
                                                            placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                            rows="3"></textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                @else
                                    <textarea class="form-control text-response"
                                        name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                        placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    {{-- Single-question sections --}}
    <div id="consent-container" class="consent-container">
      {{-- Multi-question sections --}}
      @php $t = 1; @endphp
      @php $qu = 1; @endphp
      @foreach ($concent as $spa)
          @php $questions = $spa['questions']; @endphp
          @if(count($questions) > 1)
              <section id="consent-multi-{{ $loop->index }}" class="consent-multi-section">
                  <header class="consent-header">
                      <h2 class="consent-title">T.{{ $t++ }}  {{ $spa['title'] }}</h2>
                      <p class="consent-description">{{ $spa['description'] }}</p>
                  </header>

                  <div class="consent-questions-grid">
                      @foreach ($questions as $qIndex => $q)
                          <article class="consent-question-card">
                              <div class="question-content">
                                  <h3 class="question-text">Q.{{ $qu++ }} {{ $q['question'] }}</h3>

                                  @if ($q['type'] === 'checkbox')
                                      <div class="options-group">
                                          @foreach ($q['options'] as $i => $option)
                                              <div class="form-option-container">
                                                  <div class="form-option">
                                                      <input type="checkbox" class="form-control"
                                                          name="details_{{ $spa['title'] }}_{{ $qIndex }}[]"
                                                          id="checkbox_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                          value="{{ $option['name'] }}">
                                                      <label for="checkbox_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                          {{ $option['name'] }}
                                                          @if($option['required'] == 'required')
                                                          <span class="required-indicator">*</span>
                                                          @endif
                                                      </label>
                                                  </div>
                                                  @if($option['required'] == 'required')
                                                      <div class="option-description">
                                                          <textarea class="form-control text-response"
                                                              name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                              placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                              rows="3"></textarea>
                                                      </div>
                                                  @endif
                                              </div>
                                          @endforeach
                                      </div>

                                  @elseif ($q['type'] === 'radio')
                                      <div class="options-group">
                                          @foreach ($q['options'] as $i => $option)
                                              <div class="form-option-container">
                                                  <div class="form-option">
                                                      <input type="radio" class="form-control"
                                                          name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                                          id="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                          value="{{ $option['name'] }}">
                                                      <label for="radio_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}">
                                                          {{ $option['name'] }}
                                                          @if($option['required'] == 'required')
                                                          <span class="required-indicator">*</span>
                                                          @endif
                                                      </label>
                                                  </div>
                                                  @if($option['required'] == 'required')
                                                      <div class="option-description">
                                                          <textarea class="form-control text-response"
                                                              name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc"
                                                              placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                              rows="3"></textarea>
                                                      </div>
                                                  @endif
                                              </div>
                                          @endforeach
                                      </div>

                                  @else
                                      <textarea class="form-control text-response"
                                          name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                          placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                                  @endif
                              </div>
                          </article>
                      @endforeach
                  </div>
              </section>
          @endif
      @endforeach

      {{-- Single-question sections --}}
      <div id="single-question-container" class="consent-questions-grid">
          @foreach ($concent as $spa)
              @php $questions = $spa['questions']; @endphp
              @if(count($questions) === 1)
                  @php $q = $questions[0]; @endphp
                  <article id="consent-single-{{ $loop->index }}" class="consent-single-section">
                      <header class="consent-header">
                          <h2 class="consent-title">T.{{ $t++ }} {{ $spa['title'] }}</h2>
                          <p class="consent-description">{{ $spa['description'] }}</p>
                      </header>

                      <div class="question-content">
                          <h3 class="question-text">Q.{{ $qu++ }} {{ $q['question'] }}</h3>

                          @if ($q['type'] === 'checkbox')
                              <div class="options-group">
                                  @foreach ($q['options'] as $i => $option)
                                      <div class="form-option-container">
                                          <div class="form-option">
                                              <input type="checkbox" class="form-control"
                                                  name="details_{{ $spa['title'] }}_0[]"
                                                  id="checkbox_{{ $spa['title'] }}_0_{{ $i }}"
                                                  value="{{ $option['name'] }}">
                                              <label for="checkbox_{{ $spa['title'] }}_0_{{ $i }}">
                                                  {{ $option['name'] }}
                                                  @if($option['required'] == 'required')
                                                  <span class="required-indicator">*</span>
                                                  @endif
                                              </label>
                                          </div>
                                          @if($option['required'] == 'required')
                                              <div class="option-description">
                                                  <textarea class="form-control text-response"
                                                      name="details_{{ $spa['title'] }}_0_desc[{{ $option['name'] }}]"
                                                      placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                      rows="3"></textarea>
                                              </div>
                                          @endif
                                      </div>
                                  @endforeach
                              </div>

                          @elseif ($q['type'] === 'radio')
                              <div class="options-group">
                                  @foreach ($q['options'] as $i => $option)
                                      <div class="form-option-container">
                                          <div class="form-option">
                                              <input type="radio" class="form-control"
                                                  name="details_{{ $spa['title'] }}_0"
                                                  id="radio_{{ $spa['title'] }}_0_{{ $i }}"
                                                  value="{{ $option['name'] }}">
                                              <label for="radio_{{ $spa['title'] }}_0_{{ $i }}">
                                                  {{ $option['name'] }}
                                                  @if($option['required'] == 'required')
                                                  <span class="required-indicator">*</span>
                                                  @endif
                                              </label>
                                          </div>
                                          @if($option['required'] == 'required')
                                              <div class="option-description">
                                                  <textarea class="form-control text-response"
                                                      name="details_{{ $spa['title'] }}_0_desc"
                                                      placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                      rows="3"></textarea>
                                              </div>
                                          @endif
                                      </div>
                                  @endforeach
                              </div>

                          @else
                              <textarea class="form-control text-response"
                                  name="details_{{ $spa['title'] }}_0"
                                  placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                          @endif
                      </div>
                  </article>
              @endif
          @endforeach
      </div>
    </div>
    <div class=" col-lg-12 col-md-12 mt-2 d-flex flex-column align-items-center">
      <div class="card">
        <div class="card-header bg-light d-flex justify-content-center">
          <h5 class="card-title mb-0 text-center">Signature</h5>
          </div>
          <canvas id="signatureCanvas" width="600" height="300" style="border-color: rgba(191, 191, 191, 0.361)"></canvas>
          <div class="controls d-flex flex-wrap  justify-content-center align-items-center gap-2 mb-3" style="border-color: rgba(191, 191, 191, 0.361)">
            <label for="colorPicker" class="mr-2"><strong>Pen Color:</strong></label>
            <select id="colorPicker" class="form-control w-auto mr-3">
              <option value="#000000">Black</option>
              <option value="#ff0000">Red</option>
              <option value="#007bff" selected>Blue</option>
              <option value="#28a745">Green</option>
            </select>
            <button id="clearBtn" class="btn btn-outline-secondary btn-sm mr-2">🧹 Clear</button>

          </div>
      </div>


    </div>
    <div class="submit-button-container">
      <button type="submit" class="btn btn-info btn-lg">Submit</button>
    </div>
  </div>



@endsection

@section('scripts')
<script>

  const canvas = document.getElementById('signatureCanvas');
  const ctx = canvas.getContext('2d');
  let drawing = false;
  let penColor = $('#colorPicker').val(); // Default selected color

  // Update pen color on selection
  $('#colorPicker').on('change', function () {
    penColor = $(this).val();
    ctx.strokeStyle = penColor;
  });

  ctx.strokeStyle = penColor;
  ctx.lineWidth = 2;

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const evt = e.originalEvent.touches ? e.originalEvent.touches[0] : e;
    return {
      x: evt.clientX - rect.left,
      y: evt.clientY - rect.top
    };
  }

  $('#signatureCanvas').on('mousedown touchstart', function (e) {
    e.preventDefault();
    drawing = true;
    ctx.strokeStyle = penColor;
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(pos.x, pos.y);
  });

  $('#signatureCanvas').on('mousemove touchmove', function (e) {
    if (!drawing) return;
    const pos = getPos(e);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
  });

  $('#signatureCanvas').on('mouseup mouseleave touchend', function () {
    drawing = false;
  });

  $('#clearBtn').click(function () {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    $('#signatureImage').hide();
  });

  $('#saveBtn').click(function () {
    const dataURL = canvas.toDataURL('image/png');
    $('#savedSignature').attr('src', dataURL);
    $('#signatureImage').show();
  });


  document.addEventListener('DOMContentLoaded', function() {
      // Function to toggle description box
      function toggleDescription(input) {
          const container = input.closest('.form-option-container');
          if (!container) return;

          const description = container.querySelector('.option-description');
          if (!description) return;

          if (input.checked) {
              description.classList.add('active');

              // For radio buttons, hide other descriptions in the same group
              if (input.type === 'radio') {
                  const groupName = input.name;
                  document.querySelectorAll(`input[type="radio"][name="${groupName}"]`).forEach(radio => {
                      if (radio !== input) {
                          const otherContainer = radio.closest('.form-option-container');
                          const otherDesc = otherContainer?.querySelector('.option-description');
                          if (otherDesc) {
                              otherDesc.classList.remove('active');
                          }
                      }
                  });
              }
          } else {
              description.classList.remove('active');
          }
      }

      // Initialize all description boxes based on current selections
      function initDescriptionBoxes() {
          document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => {
              toggleDescription(input);
          });
      }

      // Set up event listeners for all option containers
      document.querySelectorAll('.form-option-container').forEach(container => {
          const input = container.querySelector('input[type="checkbox"], input[type="radio"]');
          const label = container.querySelector('label');

          if (input && label) {
              // Click on label or option container
              container.addEventListener('click', function(e) {
                  // Don't process clicks on the textarea itself
                  if (e.target.tagName === 'TEXTAREA') return;

                  // For checkboxes, toggle the checked state
                  if (input.type === 'checkbox') {
                      input.checked = !input.checked;
                  }

                  // Trigger change event
                  const event = new Event('change');
                  input.dispatchEvent(event);
              });

              // Handle input changes
              input.addEventListener('change', function() {
                  toggleDescription(this);
              });
          }
      });

      // Initialize on page load
      initDescriptionBoxes();

      // Form validation for required fields
      document.querySelector('form').addEventListener('submit', function(e) {
          let isValid = true;

          document.querySelectorAll('input[type="checkbox"]:checked, input[type="radio"]:checked').forEach(input => {
              const container = input.closest('.form-option-container');
              if (!container) return;

              const description = container.querySelector('.option-description');
              if (!description) return;

              const textarea = description.querySelector('textarea[required]');
              if (textarea && !textarea.value.trim()) {
                  isValid = false;
                  textarea.classList.add('error');
                  setTimeout(() => {
                      textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
                  }, 100);
              }
          });

          if (!isValid) {
              e.preventDefault();
              alert('Please fill out all required description fields.');
          }
      });
  });
</script>
@endsection
