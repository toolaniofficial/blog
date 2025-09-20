@csrf

<div>
    <label class="block font-medium">Site Name</label>
    <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">Site Logo</label>
    <input type="file" name="site_logo" class="border rounded w-full p-2">
    @if(!empty($setting->site_logo))
        <img src="{{ asset('storage/'.$setting->site_logo) }}" class="h-12 mt-2">
    @endif
</div>

<div>
    <label class="block font-medium">Contact Email</label>
    <input type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">Contact Phone</label>
    <input type="text" name="contact_phone" value="{{ old('contact_phone', $setting->contact_phone) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">Facebook URL</label>
    <input type="url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">Twitter URL</label>
    <input type="url" name="twitter_url" value="{{ old('twitter_url', $setting->twitter_url) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">Instagram URL</label>
    <input type="url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">SEO Title</label>
    <input type="text" name="seo_title" value="{{ old('seo_title', $setting->seo_title) }}"
           class="border rounded w-full p-2">
</div>

<div>
    <label class="block font-medium">SEO Description</label>
    <textarea name="seo_description" class="border rounded w-full p-2">{{ old('seo_description', $setting->seo_description) }}</textarea>
</div>

<div>
    <label class="block font-medium">Support Info</label>
    <textarea name="support_info" class="border rounded w-full p-2">{{ old('support_info', $setting->support_info) }}</textarea>
</div>

<div class="flex justify-end">
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
</div>
