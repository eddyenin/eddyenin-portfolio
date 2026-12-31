{{-- An app screen with the code behind it. Dragging moves the line between the two. --}}
<div class="xray" data-xray>
    <div class="xray-back" aria-hidden="true">
<pre><code><i>// What happens when you press it</i>
<b>public function</b> store(ClockInRequest $request)
{
    $tenant = Tenant::<u>current</u>();

    $this-><u>authorize</u>('clock-in', $tenant);

    $entry = $request-><u>user</u>()-><u>entries</u>()
        -><u>create</u>($request-><u>validated</u>());

    ClockedIn::<u>dispatch</u>($entry);

    <b>return</b> <u>response</u>()-><u>json</u>($entry, 201);
}</code></pre>
    </div>
    <div class="xray-front" aria-hidden="true">
        <p class="x-hello">Good morning</p>
        <p class="x-time">08:03</p>
        <p class="x-press">Clock in</p>
        <ul>
            <li><span>Monday</span><span>On time</span></li>
            <li><span>Tuesday</span><span>On time</span></li>
            <li><span>Wednesday</span><span>Remote</span></li>
        </ul>
    </div>
    <span class="xray-line" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m9 7-5 5 5 5M15 7l5 5-5 5"/></svg></span>
    <input type="range" min="0" max="100" value="50" aria-label="Drag to see the code behind the screen">
</div>
