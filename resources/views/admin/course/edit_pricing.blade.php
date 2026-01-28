<div class="row mb-3">
	<label class="form-label ol-form-label col-sm-2 col-form-label">{{get_phrase('Pricing type')}}<span class="text-danger ms-1">*</span></label>
	<div class="col-sm-10">
		<div class="eRadios">
			<div class="form-check">
				<input type="radio" name="is_paid" value="1" class="form-check-input eRadioSuccess" id="paid" onchange="$('#paid-section').slideDown(200)" @if($course_details->is_paid == 1) checked @endif>
				<label for="paid" class="form-check-label">{{get_phrase('Paid')}}</label>
			</div>

			<div class="form-check">
				<input type="radio" name="is_paid" value="0" class="form-check-input eRadioSuccess" id="free" onchange="$('#paid-section').slideUp(200)" @if($course_details->is_paid != 1) checked @endif>
				<label for="free" class="form-check-label">{{get_phrase('Free')}}</label>
			</div>
		</div>
	</div>
</div>

<div class="paid-section @if($course_details->is_paid != 1) d-hidden @endif" id="paid-section">
	<div class="row mb-3">
		<label for="price" class="form-label ol-form-label col-sm-2 col-form-label">{{get_phrase('Price')}} <small>({{currency()}})</small><span class="text-danger ms-1">*</span></label>
		<div class="col-sm-10">
			<input type="number" name="price" value="{{$course_details->price}}" class="form-control ol-form-control" id="price" min="1" step=".01" placeholder="{{get_phrase('Enter your course price')}} ({{currency()}})">
		</div>
	</div>

	<div class="row mb-3">
		<label class="form-label ol-form-label col-sm-2 col-form-label">{{get_phrase('Discount type')}}</label>
		<div class="col-sm-10">
			<div class="eRadios">
				<div class="form-check">
					<input type="checkbox" name="discount_flag" value="1" class="form-check-input eRadioSuccess" id="discount_flag" @if($course_details->discount_flag == 1) checked @endif>
					<label for="discount_flag" class="form-check-label">{{get_phrase('Check if this course has discount')}}</label>
				</div>
			</div>
		</div>
	</div>

	<div class="row mb-3">
		<label for="discounted_price" class="form-label ol-form-label col-sm-2 col-form-label">{{get_phrase('Discounted price')}}</label>
		<div class="col-sm-10">
			<input type="number" name="discounted_price" value="{{$course_details->discounted_price}}" class="form-control ol-form-control" id="discounted_price" min="1" step=".01"  placeholder="{{get_phrase('Enter your discount price')}} ({{currency()}})">
		</div>
	</div>
</div>

<div class="row mb-3">
	<label class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Expiry period') }}</label>
	<div class="col-sm-10">
		<div class="eRadios">
			<div class="form-check">
				<input type="radio" id="lifetime_expiry_period" name="expiry_period" class="form-check-input eRadioSuccess" value="lifetime" onchange="$('#number_of_month').slideUp(200)" {{ $course_details->expiry_period ? '' : 'checked' }}>
				<label class="form-check-label" for="lifetime_expiry_period">{{ get_phrase('Lifetime') }}</label>
			</div>
			<div class="form-check">
				<input type="radio" id="limited_expiry_period" name="expiry_period" class="form-check-input eRadioSuccess" value="limited_time" onchange="$('#number_of_month').slideDown(200)" {{ $course_details->expiry_period ? 'checked' : '' }}>
				<label class="form-check-label" for="limited_expiry_period">{{ get_phrase('Limited time') }}</label>
			</div>
		</div>
	</div>
</div>
<div class="number-of-month @if(is_null($course_details->expiry_period)) d-hidden @endif" id="number_of_month" >

	<div class="row mb-3">
		<label class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Number of month') }}</label>

		<div class="col-sm-10">
			<input class="form-control ol-form-control" type="number" name="number_of_month" min="1" value="{{$course_details->expiry_period}}" placeholder="{{ get_phrase('After purchase, students can access the course until your selected month.') }}">
		</div>
	</div>
</div>

<div class="row mb-3">
	<label for="credit_points" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Kreditpont érték') }}</label>
	<div class="col-sm-10">
		<input type="number" name="credit_points" value="{{ old('credit_points', $course_details->credit_points ?? 0) }}" class="form-control ol-form-control" id="credit_points" min="0" max="100" placeholder="{{ get_phrase('A tanfolyam teljesítéséért járó kreditpontok száma') }}">
		<small class="form-text text-muted">
			{{ get_phrase('A tanfolyam teljesítéséért járó kreditpontok száma (0-100)') }}
		</small>
	</div>
</div>

<div class="row mb-3">
	<label for="min_watch_percentage" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Minimum megtekintési arány') }} (%)</label>
	<div class="col-sm-10">
		<input type="number" name="min_watch_percentage" value="{{ old('min_watch_percentage', $course_details->min_watch_percentage ?? 80) }}" class="form-control ol-form-control" id="min_watch_percentage" min="50" max="100" step="5" placeholder="80">
		<small class="form-text text-muted">
			{{ get_phrase('A kreditpont jóváíráshoz ennyi százalékot kell megszakítás nélkül megnézni (50-100%)') }}
		</small>
	</div>
</div>

<div class="row mb-3">
	<label for="target_user_group_id" class="form-label ol-form-label col-sm-2 col-form-label">{{ get_phrase('Célcsoport') }}</label>
	<div class="col-sm-10">
		<select name="target_user_group_id" class="form-control ol-form-control" id="target_user_group_id">
			<option value="">{{ get_phrase('Minden csoport') }}</option>
			@foreach($user_groups as $group)
				<option value="{{ $group->id }}" {{ ($course_details->target_user_group_id ?? '') == $group->id ? 'selected' : '' }}>
					{{ $group->name }}
				</option>
			@endforeach
		</select>
		<small class="form-text text-muted">
			{{ get_phrase('Melyik felhasználói csoport számára kötelező ez a tanfolyam') }}
		</small>
	</div>
</div>