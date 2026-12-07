@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Code')</th>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Badge')</th>
                                    <th>@lang('Discount')</th>
                                    <th>@lang('Min Order')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($coupons as $coupon)
                                    <tr>
                                        <td><span class="badge badge--primary">{{ $coupon->code }}</span></td>
                                        <td>
                                            <strong>{{ __($coupon->title) }}</strong><br>
                                            <small class="text-muted">{{ __($coupon->subtitle) }}</small>
                                        </td>
                                        <td>{{ __($coupon->badge_text) }}</td>
                                        <td>
                                            @if ($coupon->discount_type == 1)
                                                {{ getAmount($coupon->discount_amount) }}%
                                            @else
                                                {{ showAmount($coupon->discount_amount) }}
                                            @endif
                                        </td>
                                        <td>{{ showAmount($coupon->min_order) }}</td>
                                        <td>@php echo $coupon->statusBadge @endphp</td>
                                        <td>
                                            <div class="button--group">
                                                <button type="button" class="btn btn-sm btn-outline--primary editBtn"
                                                    data-coupon="{{ $coupon }}">
                                                    <i class="la la-pencil"></i>@lang('Edit')
                                                </button>
                                                @if ($coupon->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                        data-question="@lang('Enable this coupon?')"
                                                        data-action="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="la la-eye"></i>@lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                        data-question="@lang('Disable this coupon?')"
                                                        data-action="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="la la-eye-slash"></i>@lang('Disable')
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No coupons found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($coupons->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($coupons) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Coupon Modal -->
    <div id="couponModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add Coupon')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.coupon.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Coupon Code')</label>
                            <input type="text" name="code" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Title')</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>@lang('Subtitle')</label>
                            <input type="text" name="subtitle" class="form-control" placeholder="e.g. On Orders Above 100.00">
                        </div>
                        <div class="form-group">
                            <label>@lang('Badge Text')</label>
                            <input type="text" name="badge_text" class="form-control" value="SPECIAL OFFER">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Discount Type')</label>
                                    <select name="discount_type" class="form-control" required>
                                        <option value="1">@lang('Percentage (%)')</option>
                                        <option value="2">@lang('Fixed Amount')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Discount Amount')</label>
                                    <input type="number" step="any" name="discount_amount" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Minimum Order Amount')</label>
                            <input type="number" step="any" name="min_order" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <button type="button" class="btn btn-sm btn-outline--primary addBtn"><i class="las la-plus"></i>@lang('Add New')</button>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            var modal = $('#couponModal');
            $('.addBtn').on('click', function() {
                modal.find('form').attr('action', '{{ route('admin.coupon.store') }}');
                modal.find('.modal-title').text('@lang('Add Coupon')');
                modal.find('form')[0].reset();
                modal.modal('show');
            });

            $('.editBtn').on('click', function() {
                var coupon = $(this).data('coupon');
                modal.find('form').attr('action', '{{ route('admin.coupon.store') }}/' + coupon.id);
                modal.find('.modal-title').text('@lang('Edit Coupon')');
                modal.find('[name=code]').val(coupon.code);
                modal.find('[name=title]').val(coupon.title);
                modal.find('[name=subtitle]').val(coupon.subtitle);
                modal.find('[name=badge_text]').val(coupon.badge_text);
                modal.find('[name=discount_type]').val(coupon.discount_type);
                modal.find('[name=discount_amount]').val(coupon.discount_amount);
                modal.find('[name=min_order]').val(coupon.min_order);
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
