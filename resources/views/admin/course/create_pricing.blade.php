<div class="row mb-3">
    <label class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Pricing type') }}<span class="text-danger ms-1">*</span></label>
    <div class="col-sm-10">
        <div class="eRadios">
            <div class="form-check">
                <input type="radio" name="is_paid" value="1" class="form-check-input eRadioSuccess" id="paid" onchange="$('#paid-section').slideDown(200)" checked>
                <label for="paid" class="form-check-label">{{ get_phrase('Paid') }}</label>
            </div>

            <div class="form-check">
                <input type="radio" name="is_paid" value="0" class="form-check-input eRadioSuccess" id="free" onchange="$('#paid-section').slideUp(200)">
                <label for="free" class="form-check-label">{{ get_phrase('Free') }}</label>
            </div>
        </div>
    </div>
</div>

<div class="paid-section" id="paid-section">
    <div class="row mb-3">
        <label for="price" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Price') }} <small>({{ currency() }})</small><span class="text-danger ms-1">*</span></label>
        <div class="col-sm-10">
            <input type="number" name="price" class="form-control ol-form-control" id="price" min="1" step=".01" placeholder="{{ get_phrase('Enter your course price') }} ({{ currency() }})">
        </div>
    </div>

    <div class="row mb-3">
        <label class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Discount type') }}</label>
        <div class="col-sm-10">
            <div class="eRadios">
                <div class="form-check">
                    <input type="checkbox" name="discount_flag" value="1" class="form-check-input eRadioSuccess" id="discount_flag">
                    <label for="discount_flag" class="form-check-label">{{ get_phrase('Check if this course has discount') }}</label>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <label for="discounted_price" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Discounted price') }}</label>
        <div class="col-sm-10">
            <input type="number" name="discounted_price" class="form-control ol-form-control" id="discounted_price" min="1" step=".01" placeholder="{{ get_phrase('Enter your discount price') }} ({{ currency() }})">
        </div>
    </div>
</div>

<div class="row mb-3">
    <label for="credit_points" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Kreditpont érték') }}</label>
    <div class="col-sm-10">
        <input type="number" name="credit_points" value="0" class="form-control ol-form-control" id="credit_points" min="0" max="100" placeholder="{{ get_phrase('A tanfolyam teljesítéséért járó kreditpontok száma') }}">
        <small class="form-text text-muted">
            {{ get_phrase('A tanfolyam teljesítéséért járó kreditpontok száma (0-100)') }}
        </small>
    </div>
</div>

<div class="row mb-3">
    <label for="target_user_group_id" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Célcsoport') }}</label>
    <div class="col-sm-10">
        <select name="target_user_group_id" class="form-control ol-form-control" id="target_user_group_id">
            <option value="">{{ get_phrase('Minden csoport') }}</option>
            @if(isset($user_groups))
                @foreach($user_groups as $group)
                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                @endforeach
            @endif
        </select>
        <small class="form-text text-muted">
            {{ get_phrase('Melyik felhasználói csoport számára kötelező ez a tanfolyam') }}
        </small>
    </div>
</div>
