<div class="mb-3">
    <label for="name">Name:</label>
    <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control"
        maxlength="255" required>
</div>
<div class="mb-3">
    <label for="email">Email:</label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
        class="form-control" maxlength="255" required>
</div>
<div class="mb-3">
    <label for="password">Password:</label>
    <input id="password" type="password" name="password" class="form-control" minlength="6" @required(!isset($user))>
    @if (isset($user))
        <small class="text-muted">Leave blank to keep the current password.</small>
    @else
        <small class="text-muted">Use at least 6 characters.</small>
    @endif
</div>
<div class="mb-3">
    <label for="password_confirmation">Confirm Password:</label>
    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="6"
        @required(!isset($user))>
</div>
