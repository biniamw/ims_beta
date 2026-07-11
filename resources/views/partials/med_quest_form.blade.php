{{-- Multi-question sections --}}
@php $t = 1; @endphp
@php $qu = 1; @endphp
@foreach ($concent as $spa)
    <input type="hidden" name="med_concent_form_id" id="med_concent_form_id" value="{{ $spa['id'] }}">
    @php $questions = $spa['questions']; @endphp
    @if (count($questions) > 1)
        <section id="consent-multi-{{ $loop->index }}" class="consent-multi-section">
            <header class="consent-header">
                <h2 class="consent-title">T.{{ $t++ }} {{ $spa['title'] }}</h2>
                <p class="consent-description">{{ $spa['description'] }}</p>
            </header>
            @php $qu_ch = 1; @endphp
            <div class="consent-questions-grid">
                @foreach ($questions as $qIndex => $q)
                    {{-- // --}}
                    @php
                        $qtIndex = $q['question_id'];
                    @endphp
                    {{-- // --}}
                    <article class="consent-question-card">
                        <div class="question-content">
                            <h3 class="question-text">Q.{{ $qu_ch++ }} {{ $q['question'] }}
                                @if ($q['required'] == '1')
                                    <span class="text-danger">*</span>
                                @endif
                            </h3>
                            @if ($q['type'] === 'checkbox')
                                <b class="text-danger md-error-label"
                                    id="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}-error"></b>
                                <div class="options-group">
                                    @foreach ($q['options'] as $i => $option)
                                        {{-- // --}}
                                        @php
                                            $ii = $option['id'];
                                        @endphp
                                        {{-- // --}}
                                        <div class="form-option-container">
                                            <div class="form-option">
                                                <input type="checkbox" class="form-control option-trigger"
                                                    name="details_{{ $spa['title'] }}_{{ $qIndex }}[]"
                                                    id="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                                    value="{{ $option['name'] }}"
                                                    onchange="removeTextfieldValidation(this)"
                                                    @if (in_array($option['required'], ['required', 'optional'])) data-target="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                        data-required="{{ $option['required'] }}" @endif
                                                    @if ($loop->first && $q['required']) required="required" @endif>
                                                <label
                                                    for="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}">
                                                    {{ $option['name'] }}
                                                </label>
                                            </div>
                                            @if (in_array($option['required'], ['required', 'optional']))
                                                <div class="option-description"
                                                    id="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                    style="display: none;">
                                                    <textarea class="form-control text-response"
                                                        name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                        id="details_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}_desc"
                                                        data-parent="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                                        placeholder="Please describe your selection of {{ $option['name'] }} @if ($option['required'] == 'required') * @endif"
                                                        rows="3"></textarea>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($q['type'] === 'radio')
                                <b class="text-danger md-error-label"
                                    id="radio_{{ $spa['id'] }}_{{ $qtIndex }}-error"></b>
                                <div class="options-group">
                                    @foreach ($q['options'] as $i => $option)
                                        {{-- // --}}
                                        @php
                                            $ii = $option['id'];
                                        @endphp
                                        {{-- // --}}
                                        <div class="form-option-container">
                                            <div class="form-option">
                                                <input type="radio" class="form-control option-trigger"
                                                    name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                                    id="radio_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                                    value="{{ $option['name'] }}"
                                                    onchange="removeTextfieldValidation(this)"
                                                    @if (in_array($option['required'], ['required', 'optional'])) data-target="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                        data-required="{{ $option['required'] }}" @endif
                                                    @if ($loop->first && $q['required']) required="required" @endif>
                                                <label
                                                    for="radio_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}">
                                                    {{ $option['name'] }}
                                                </label>
                                            </div>
                                            @if (in_array($option['required'], ['required', 'optional']))
                                                <div class="option-description"
                                                    id="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                    style="display: none;">
                                                    <textarea class="form-control text-response"
                                                        name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                        id="details_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}_desc"
                                                        data-parent="radio_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                                        placeholder="Description for {{ $option['name'] }} @if ($option['required'] == 'required') * @endif" rows="3"></textarea>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <b class="text-danger md-error-label"
                                    id="textarea_{{ $spa['id'] }}_{{ $qtIndex }}-error"></b>
                                <textarea class="form-control text-response" name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                    id="textarea_{{ $spa['id'] }}_{{ $qtIndex }}" placeholder="{{ __('Your response...') }}" rows="3"
                                    onkeyup="removeTextfieldValidation(this)" @if ($q['required'] == '1') required="required" @endif></textarea>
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
        @if (count($questions) === 1)
            @php $q = $questions[0]; @endphp
            {{-- // --}}
            @php
                $qtIndex = $q['question_id'];
            @endphp
            {{-- // --}}
            <article id="consent-single-{{ $loop->index }}" class="consent-single-section">
                <header class="consent-header">
                    <h2 class="consent-title">T.{{ $t++ }} {{ $spa['title'] }}</h2>
                    <p class="consent-description">{{ $spa['description'] }}</p>
                </header>

                <div class="question-content">
                    <h3 class="question-text">Q.{{ $qu }} {{ $q['question'] }}
                        @if ($q['required'] == '1')
                            <span class="text-danger">*</span>
                        @endif
                    </h3>

                    @if ($q['type'] === 'checkbox')
                        <b class="text-danger md-error-label"
                            id="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}-error"></b>
                        <div class="options-group">
                            @foreach ($q['options'] as $i => $option)
                                {{-- // --}}
                                @php
                                    $ii = $option['id'];
                                @endphp
                                {{-- // --}}
                                <div class="form-option-container">
                                    <div class="form-option">
                                        <input type="checkbox" class="form-control option-trigger"
                                            name="details_{{ $spa['title'] }}_{{ $qIndex }}[]"
                                            id="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                            value="{{ $option['name'] }}" onchange="removeTextfieldValidation(this)"
                                            @if (in_array($option['required'], ['required', 'optional'])) data-target="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                data-required="{{ $option['required'] }}" @endif
                                            @if ($loop->first && $q['required']) required="required" @endif>
                                        <label
                                            for="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}">
                                            {{ $option['name'] }}
                                        </label>
                                    </div>
                                    @if (in_array($option['required'], ['required', 'optional']))
                                        <div class="option-description"
                                            id="textarea_{{ $spa['id'] }}_{{ $qIndex }}_{{ $i }}"
                                            style="display: none;">
                                            <textarea class="form-control text-response"
                                                name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                id="details_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}_desc"
                                                data-parent="checkbox_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                                placeholder="Please describe your selection of {{ $option['name'] }} @if ($option['required'] == 'required') * @endif"
                                                rows="3"></textarea>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @elseif ($q['type'] === 'radio')
                        <b class="text-danger md-error-label"
                            id="radio_{{ $spa['id'] }}_{{ $qtIndex }}-error"></b>
                        <div class="options-group">
                            @foreach ($q['options'] as $i => $option)
                                {{-- // --}}
                                @php
                                    $ii = $option['id'];
                                @endphp
                                {{-- // --}}
                                <div class="form-option-container">
                                    <div class="form-option">
                                        <input type="radio" class="form-control option-trigger"
                                            name="details_{{ $spa['title'] }}_{{ $qIndex }}"
                                            id="radio_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                            value="{{ $option['name'] }}" onchange="removeTextfieldValidation(this)"
                                            @if (in_array($option['required'], ['required', 'optional'])) data-target="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                                data-required="{{ $option['required'] }}" @endif
                                            @if ($loop->first && $q['required']) required="required" @endif>
                                        <label
                                            for="radio_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}">
                                            {{ $option['name'] }}
                                        </label>
                                    </div>
                                    @if (in_array($option['required'], ['required', 'optional']))
                                        <div class="option-description"
                                            id="textarea_{{ $spa['title'] }}_{{ $qIndex }}_{{ $i }}"
                                            style="display: none;">
                                            <textarea class="form-control text-response"
                                                name="details_{{ $spa['title'] }}_{{ $qIndex }}_desc[{{ $option['name'] }}]"
                                                id="details_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}_desc"
                                                data-parent="radio_{{ $spa['id'] }}_{{ $qtIndex }}_{{ $ii }}"
                                                placeholder="Description for {{ $option['name'] }}
                                            @if ($option['required'] == 'required') * @endif"
                                                rows="3"></textarea>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <b class="text-danger md-error-label"
                            id="textarea_{{ $spa['id'] }}_{{ $qtIndex }}-error"></b>
                        <textarea class="form-control text-response" name="details_{{ $spa['title'] }}_0"
                            id="textarea_{{ $spa['id'] }}_{{ $qtIndex }}" placeholder="{{ __('Your response...') }}"
                            rows="3" onkeyup="removeTextfieldValidation(this)"
                            @if ($q['required'] == '1') required="required" @endif></textarea>
                    @endif
                </div>
            </article>
        @endif
    @endforeach
</div>
<div class="container">
    <div class="p-1 rounded-4 shadow-lg bg-white border border-light">
        <!-- Section Title -->
        <h5 class="fw-bold text-primary">Terms & Conditions</h5>
        <p class="text-muted small">
            Please review our terms and conditions before receiving any services.
        </p>
        <!-- Terms List -->
        <div class="p-1 bg-light rounded-3 border" style="max-height: 250px; overflow-y: auto;">
            @foreach ($terms as $t)
                <div class="mb-1">
                    <!-- Title as heading -->
                    <h6 class="fw-bold text-dark mb-1">{{ $t->title ?? 'Terms & Conditions' }}</h6>
                    <!-- Name in paragraph -->
                    <p class="small text-secondary mb-1">{{ $t->name }}</p>
                </div>
            @endforeach
        </div>
        <!-- Consent Checkbox -->
        <div class="form-check mt-1">
            <input class="form-check-input border-primary" type="checkbox" id="spaConsentCheck"
                name="spaConsentCheck">
            <label class="form-check-label small text-dark" for="spaConsentCheck">
                I have read and agree to the clinic's terms and conditions. <span class="text-danger">*</span>
            </label>
        </div>
        <div class="form-check" id="manualSignDiv" style="display: none;">
            <input class="form-check-input border-primary" type="checkbox" id="manualSignatureCheck"
                name="manualSignatureCheck">
            <label class="form-check-label small text-dark" for="manualSignatureCheck">
                I prefer to sign manually
            </label>
        </div>
    </div>
</div>
<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 mt-1 d-flex flex-column align-items-center signature_div">
    <div class="card" id="signature_div" style="display: none;">
        <div class="card-header bg-light justify-content-center">
            <div class="col-12 text-center">
                <h5 class="card-title mb-0">
                    <b>Signature</b> <span class="text-danger">*</span>
                </h5>
                <h6 class="card-subtitle text-muted text-danger"><span class="text-danger"
                        id="signature-error"></span></h6>
            </div>
            <div class="mcol-12 text-center">
                <div class="error-message text-danger small" style="display: none;"></div>
            </div>
        </div>
        <div class="rows">
            <div class="col-12 d-flex justify-content-betweenn">
                <div class="form-check mt-1 col-6 pl-1" id="representativeDiv">
                    <input class="form-check-input border-primary" type="checkbox" id="representativeCheck"
                        name="representativeCheck">
                    I am signing on behalf of someone else (representative)
                </div>
                <!-- Representative Name (hidden by default) -->
                <div id="representativeNameDiv" class="p-1 justify-content-center col-6" style="display: none;">
                    {{-- <label for="representativeName" class="form-label small mb-0">Representative Name:</label> --}}
                    <div class="flex-grow-1">
                        <input type="text" id="representativeName" name="representativeName" class="form-control"
                            placeholder="Enter representative's full name" style="text-align: center;">
                        <div class="error-message text-danger small" id="representativeName_error"
                            style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-1 text-center">
            <canvas id="signatureCanvas" width="600" height="300" class="border"
                style="border-color: rgba(191, 191, 191, 0.361);"></canvas>

            <div class="controls d-flex flex-wrap justify-content-center align-items-center gap-1">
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

                <button type="button" id="clearBtn" class="btn btn-outline-secondary btn-sm mt-1">🧹 Clear</button>
            </div>
        </div>
</div>
    {{-- <div class="col-12 submit-button-container mt-2 d-flex justify-content-center" id="div_submit">
    <button type="submit" class="btn btn-info btn-lg" id="concentSaveBtn">Save</button>
</div> --}}