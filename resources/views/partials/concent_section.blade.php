@once
<style>
@media (min-width: 300px) and (max-width: 550px) {
    .concent-section-responsive #consent-container {
        min-width: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0.5rem !important;
        border-radius: 10px !important;
        zoom: 0.20;
        box-sizing: border-box;
    }

    .concent-section-responsive .container {
        max-width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .concent-section-responsive .consent-questions-grid {
        grid-template-columns: 1fr !important;
        gap: 0.6rem !important;
    }

    .concent-section-responsive #single-question-container {
        grid-template-columns: 1fr !important;
    }

    .concent-section-responsive .consent-multi-section,
    .concent-section-responsive .consent-question-card,
    .concent-section-responsive .consent-single-section {
        padding: 0.75rem !important;
        margin-bottom: 0.7rem !important;
        border-radius: 10px !important;
    }

    .concent-section-responsive .consent-title {
        font-size: 0.95rem !important;
        line-height: 1.35 !important;
    }

    .concent-section-responsive .consent-description {
        font-size: 0.78rem !important;
        line-height: 1.35 !important;
        margin-bottom: 0.4rem !important;
    }

    .concent-section-responsive .question-text {
        font-size: 0.88rem !important;
        line-height: 1.4 !important;
    }

    .concent-section-responsive .form-option-container {
        margin-bottom: 0.4rem !important;
        padding: 0.45rem !important;
        border-radius: 8px !important;
    }

    .concent-section-responsive .options-group {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }

    .concent-section-responsive .form-option {
        display: flex !important;
        align-items: flex-start !important;
        gap: 0.45rem;
        margin-bottom: 0 !important;
    }

    .concent-section-responsive .form-option .option-trigger,
    .concent-section-responsive input.option-trigger[type='checkbox'],
    .concent-section-responsive input.option-trigger[type='radio'] {
        width: 16px !important;
        height: 16px !important;
        min-width: 16px !important;
        max-width: 16px !important;
        margin: 0 !important;
        padding: 0 !important;
        flex: 0 0 16px;
        display: inline-block !important;
    }

    .concent-section-responsive .form-option label {
        margin: 0 !important;
        font-size: 0.82rem !important;
        line-height: 1.35 !important;
        flex: 1 1 auto;
        word-break: break-word;
    }

    .concent-section-responsive .option-description {
        margin-top: 0.45rem !important;
        padding-left: 0 !important;
    }

    .concent-section-responsive .option-description textarea,
    .concent-section-responsive .text-response {
        width: 100% !important;
        font-size: 0.82rem !important;
    }

    .concent-section-responsive .form-check-label {
        font-size: 0.8rem !important;
        line-height: 1.35 !important;
    }

    .concent-section-responsive #signature_div {
        width: 100% !important;
    }

    .concent-section-responsive #signature_div .rows .col-12 {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .concent-section-responsive #representativeDiv,
    .concent-section-responsive #representativeNameDiv {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .concent-section-responsive #representativeName {
        font-size: 0.82rem !important;
    }

    .concent-section-responsive #signatureCanvas {
        width: 100% !important;
        max-width: 100% !important;
        height: 180px !important;
    }

    .concent-section-responsive .submit-button-container {
        width: 100%;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .concent-section-responsive #submit_conete {
        width: 100% !important;
        max-width: 280px !important;
        font-size: 0.9rem !important;
        padding: 0.45rem 0.75rem !important;
    }
}
</style>
@endonce

<div class="concent-section-responsive">
{{-- Multi-question sections --}}
@php $t = 1; @endphp
@php $qu = 1; @endphp
@foreach ($concent->reverse() as $spa)
    {{-- FIXED: Use original ascending order from view data (no reverse) --}}
    @php $questions = $spa['questions']; @endphp

    @if(count($questions) > 1)
        @php $filteredQuestions = $questions->filter(function ($q) { return $q['question_status_id'] == 9; }); @endphp
        @if($filteredQuestions->count() > 0)
            <section id="consent-multi-{{ $loop->index }}" class="consent-multi-section">
                <header class="consent-header">
                    <h2 class="consent-title">T.{{ $t++ }} {{ $spa['title'] }}</h2>
                    <p class="consent-description">{{ $spa['description'] }}</p>
                </header>
                @php $qu_ch = 1; @endphp
                <div class="consent-questions-grid">
                    @foreach ($filteredQuestions as $qIndex => $q)
                        <article class="consent-question-card" data-question-id="{{ $qIndex }}" data-required="{{ $q['required'] }}">
                            <div class="question-content">
                                <h3 class="question-text">Q.{{ $qu_ch++ }} {{ $q['question'] }}
                                    @if($q['required'] == 'required')
                                        <span class="text-danger">*</span>
                                    @endif
                                </h3>
                                <div class="error-message text-danger small" style="display: none;"></div>
                                @if ($q['type'] === 'checkbox')
                                    <div class="options-group">
                                        @foreach ($q['options'] as $i => $option)
                                            <div class="form-option-container">
                                                <div class="form-option">
                                                    <input type="checkbox" class="form-control option-trigger"
                                                           name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}[]"
                                                           id="checkbox_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}"
                                                           value="{{ $option['name'] }}"
                                                           data-target="textarea_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}"
                                                           @if($option['required'] == 'required') data-required="required" @endif
                                                            @if($option['required'] == 'none') data-required="none" @endif>
                                                    <label for="checkbox_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}">
                                                        {{ $option['name'] }}
                                                        @if($option['required'] == 'required' && $option['name'] != 'none')
                                                            <span class="required-indicator">*</span>
                                                        @endif

                                                    </label>
                                                    <!-- Hidden input to store option index -->
                                                    <input type="hidden" name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_option_{{ $i }}" value="{{ $option['name'] }}">
                                                </div>
                                                <div class="option-description" id="textarea_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}" style="display: none;">
                                                    <textarea class="form-control text-response"
                                                              name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_desc_{{ $i }}"
                                                              placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                              rows="3"></textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($q['type'] === 'radio')
                                    <div class="options-group">
                                        @foreach ($q['options'] as $i => $option)
                                            <div class="form-option-container">
                                                <div class="form-option">
                                                    <input type="radio" class="form-control option-trigger"
                                                           name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}"
                                                           id="radio_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}"
                                                           value="{{ $option['name'] }}"
                                                           data-target="textarea_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}"
                                                            @if($option['required'] == 'required') data-required="required" @endif
                                                             @if($option['required'] == 'none') data-required="none" @endif
                                                              @if($option['required'] == 'none') data-required="none" @endif>
                                                    <label for="radio_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}">
                                                        {{ $option['name'] }}
                                                      @if($option['required'] == 'required' && $option['name'] != 'none')
                                                          <span class="required-indicator">*</span>
                                                      @endif

                                                    </label>
                                                    <!-- Hidden input to store option index -->
                                                    <input type="hidden" name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_option_{{ $i }}" value="{{ $option['name'] }}">
                                                </div>
                                                <div class="option-description" id="textarea_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_{{ $i }}" style="display: none;">
                                                    <textarea class="form-control text-response"
                                                              name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}_desc_{{ $i }}"
                                                              placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                              rows="3"></textarea>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <textarea class="form-control text-response"
                                              name="details_{{ Str::slug($spa['title'], '_') }}_{{ $qIndex }}"
                                              placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
@endforeach

{{-- Single-question sections --}}
<div id="single-question-container" class="consent-questions-grid">
@foreach ($concent->reverse() as $spa)
    @php $questions = $spa['questions']; @endphp

        @if(count($questions) === 1)
            @php $q = $questions[0]; @endphp
            @if($q['question_status_id'] == 9)
                <article id="consent-single-{{ $loop->index }}" class="consent-single-section" data-question-id="0" data-required="{{ $q['required'] }}">
                    <header class="consent-header">
                        <h2 class="consent-title">T.{{ $t++ }} {{ $spa['title'] }}</h2>
                        <p class="consent-description">{{ $spa['description'] }}</p>
                    </header>
                    <div class="question-content">
                        <h3 class="question-text">Q.{{ $qu }} {{ $q['question'] }}
                            @if($q['required'] == 'required')
                                <span class="text-danger">*</span>
                            @endif
                        </h3>
                        <div class="error-message text-danger small" style="display: none;"></div>
                        @if ($q['type'] === 'checkbox')
                            <div class="options-group">
                                @foreach ($q['options'] as $i => $option)
                                    <div class="form-option-container">
                                        <div class="form-option">
                                            <input type="checkbox" class="form-control option-trigger"
                                                   name="details_{{ Str::slug($spa['title'], '_') }}_0[]"
                                                   id="checkbox_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}"
                                                   value="{{ $option['name'] }}"
                                                   data-target="textarea_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}"
                                                   @if($option['required'] == 'required') data-required="required" @endif
                                                    @if($option['required'] == 'none') data-required="none" @endif>
                                            <label for="checkbox_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}">
                                                {{ $option['name'] }}
                                                @if($option['required'] == 'required' && $option['name'] != 'none')
                                                    <span class="required-indicator">*</span>
                                                @endif

                                            </label>
                                            <!-- Hidden input to store option index -->
                                            <input type="hidden" name="details_{{ Str::slug($spa['title'], '_') }}_0_option_{{ $i }}" value="{{ $option['name'] }}">
                                        </div>
                                        <div class="option-description" id="textarea_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}" style="display: none;">
                                            <textarea class="form-control text-response"
                                                      name="details_{{ Str::slug($spa['title'], '_') }}_0_desc_{{ $i }}"
                                                      placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                      rows="3"></textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($q['type'] === 'radio')
                            <div class="options-group">
                                @foreach ($q['options'] as $i => $option)
                                    <div class="form-option-container">
                                        <div class="form-option">
                                            <input type="radio" class="form-control option-trigger"
                                                   name="details_{{ Str::slug($spa['title'], '_') }}_0"
                                                   id="radio_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}"
                                                   value="{{ $option['name'] }}"
                                                   data-target="textarea_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}"
                                                    @if($option['required'] == 'required') data-required="required" @endif
                                                     @if($option['required'] == 'none') data-required="none" @endif>
                                            <label for="radio_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}">
                                                {{ $option['name'] }}
                                              @if($option['required'] == 'required' && $option['name'] != 'none')
                                                  <span class="required-indicator">*</span>
                                              @endif

                                            </label>
                                            <!-- Hidden input to store option index -->
                                            <input type="hidden" name="details_{{ Str::slug($spa['title'], '_') }}_0_option_{{ $i }}" value="{{ $option['name'] }}">
                                        </div>
                                        <div class="option-description" id="textarea_{{ Str::slug($spa['title'], '_') }}_0_{{ $i }}" style="display: none;">
                                            <textarea class="form-control text-response"
                                                      name="details_{{ Str::slug($spa['title'], '_') }}_0_desc_{{ $i }}"
                                                      placeholder="Please describe your selection of {{ $option['name'] }}..."
                                                      rows="3"></textarea>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <textarea class="form-control text-response"
                                      name="details_{{ Str::slug($spa['title'], '_') }}_0"
                                      placeholder="{{ __('Your response...') }}" rows="3"></textarea>
                        @endif
                    </div>
                </article>
            @endif
        @endif
    @endforeach
</div>

<div class="container">
    <div class="p-2 rounded-4 shadow-lg bg-white border border-light">
        <!-- Section Title -->
        <h5 class="fw-bold text-primary mb-1">Terms & Conditions</h5>
        <p class="text-muted small mb-1">
            Please review our terms and conditions before receiving any services.
        </p>

        <!-- Terms List -->
        <div class="p-1 bg-light rounded-3 border" style="max-height: 250px; overflow-y: auto;">
            @foreach ($terms as $title => $items)
                <div>
                    <!-- Group title -->
                    <h6 class="fw-bold text-dark mb-1">{{ $title ?? 'General Terms & Conditions' }}</h6>

                    <!-- List all names under this title -->
                    <ul class="ps-3">
                        @foreach ($items as $term)
                            <li class="small text-secondary">{{ $term->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>


        <!-- Consent Checkbox -->
          <div class="form-check mt-2">
            <input class="form-check-input border-primary spaConsentCheck" type="checkbox"
                  id="spaConsentCheck" name="spaConsentCheck">
            <label class="form-check-label small text-dark" for="spaConsentCheck">
                I have read and agree to the spa's terms and conditions.
            </label>
            <div class="error-message text-danger small" style="display: none;"></div>
          </div>

          <!-- Representative Option -->



          <div class="form-check mt-1"  id="manualSignDiv">
            <input class="form-check-input border-primary" type="checkbox"
                  id="representativeCheck_manual" name="representativeCheck_manual">
            <label class="form-check-label small text-dark" for="representativeCheck_manual">
                I prefer to sign manually
            </label>
          </div>


        <!-- Representative Name Field (Hidden by Default) -->
        <div id="representativeNameField" class="mt-1 d-none">
            <label class="form-label small fw-bold" for="representativeName">
                If you are a representative, please enter your full name:
            </label>
            {{-- <input type="text" class="form-control form-control-sm" id="representativeName" name="representativeName" placeholder="Full name of representative"> --}}
        </div>
    </div>
</div>

<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-1 d-flex flex-column align-items-center signature_div">
<div class="card" id="signature_div">
  <div class="card-header bg-light justify-content-center">
     <div class="col-12 text-center">
        <h5 class="card-title mb-0">
            <b>Signature</b> <span class="text-danger">*</span>
        </h5>
     </div>
    <div class="mcol-12 text-center">
        <div class="error-message text-danger small" style="display: none;"></div>
    </div>
  </div>
      <div class="rows">
      <div class="col-12 d-flex justify-content-between align-items-center flex-wrap">
            <div class="form-check mt-1 col-auto d-flex align-items-center" id="representativeDiv">
                <input class="form-check-input border-primary" type="checkbox"
                      id="representativeCheck" name="representativeCheck">
                <label class="form-check-label small text-dark text-nowrap ml-1" for="representativeCheck">
                    I am signing on behalf of someone else (representative)
                </label>
            </div>

            <!-- Representative Name (hidden by default) -->
            <div id="representativeNameDiv" class="p-1 justify-content-center col" style="display: none;">
                {{-- <label for="representativeName" class="form-label small mb-0">Representative Name:</label> --}}
              <div class="flex-grow-1">
                  <input type="text" id="representativeName" name="representativeName" class="form-control" placeholder="Enter representative's full name" style="text-align: center;">

                  <div class="error-message text-danger small" id="representativeName_error" style="display: none;"></div>
              </div>
            </div>
      </div>
  </div>



    <div class="p-1 text-center w-100 d-flex flex-column align-items-center">
        <canvas id="signatureCanvas" width="900" height="300" class="border" style="border-color: rgba(191, 191, 191, 0.361); max-width:700px; width:100%; height:300px;"></canvas>

        <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-1 mt-2 w-100">
            <div class="row" style="display:none;">
                <label for="colorPicker" class="col-auto col-form-label"><strong>Pen Color:</strong></label>
                <div class="col-auto">
                    <select id="colorPicker" class="form-control w-auto">
                        <option value="#007bff" selected>Blue</option>
                        <option value="#000000">Black</option>
                        <option value="#ff0000">Red</option>
                        <option value="#28a745">Green</option>
                    </select>
                </div>
            </div>

            <button type="button" id="clearBtn" class="btn btn-outline-secondary btn-sm">🧹 Clear</button>
        </div>
    </div>
</div>

</div>
 <input type="hidden" id="signature_data" name="signature">
<div class="col-12 submit-button-container mt-1 d-flex justify-content-center" id="div_submit">
    <button type="submit" class="btn btn-info btn-lg" id="submit_conete">Submit</button>
</div>
</div>
