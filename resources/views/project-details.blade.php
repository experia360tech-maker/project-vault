<section>
    <label>GitHub repository<input type="url" name="github" maxlength="255" placeholder="https://github.com/owner/repo" value="{{ old('github',$record['github']??'') }}"></label>
    <div class="grid">
        <label>Domain expiry<input type="date" name="domain_expiry" value="{{ old('domain_expiry',$record['domain_expiry']??'') }}"></label>
        <label>Hosting expiry<input type="date" name="hosting_expiry" value="{{ old('hosting_expiry',$record['hosting_expiry']??'') }}"></label>
    </div>
    <p>Optional. Dashboard reminders start 30 days before expiry (India time). Update the date after renewal.</p>
</section>
