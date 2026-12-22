<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\SwimEvent;
use App\Models\Swimmer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SwimEventTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        if (config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url')) {
            throw new \LogicException('The tests require a temporary SQLite database.');
        }
    }

    private function swimmer($name)
    {
        return Swimmer::create([
            'first_name' => $name, 'last_name' => 'Borg', 'level' => 'Advanced', 'age' => 20
        ]);
    }

    private function eventData($capacity = 2)
    {
        return [
            'title' => 'Spring Gala', 'location' => 'National Pool', 'capacity' => $capacity,
            'event_date' => today()->addDays(2)->toDateString(), 'start_time' => '10:00'
        ];
    }

    private function entry($swimmer, $event)
    {
        return ['swimmer_id' => $swimmer->id, 'swim_event_id' => $event->id];
    }

    public function test_empty_lists_and_forms_open()
    {
        foreach (['/', '/swimmers', '/swimming-events', '/registrations'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['swimmers', 'events'] as $name) {
            $this->get(route($name . '.create'))->assertOk()->assertSee('name="_token"', false);
        }
        $this->get('/registrations/create')->assertOk()->assertSee('Add swimmer')->assertSee('Add event');
    }

    public function test_swimmer_create_read_update_delete_and_allowed_fields()
    {
        $data = ['first_name' => 'Kai', 'last_name' => 'Vella', 'age' => 20, 'level' => 'Beginner'];
        $this->post('/swimmers', $data + ['id' => 99])->assertRedirect(route('swimmers.index'));
        $swimmer = Swimmer::firstOrFail();
        $this->assertNotEquals(99, $swimmer->id);
        $url = '/swimmers/' . $swimmer->id;
        $this->get($url)->assertOk()->assertSee('Kai Vella');
        $this->get($url . '/edit')->assertOk()->assertSee('value="PUT"', false);
        $data['level'] = 'Advanced';
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('swimmers', $data);
        $this->delete($url)->assertRedirect(route('swimmers.index'));
        $this->get($url)->assertNotFound();
    }

    public function test_event_rename_redirects_an_old_link_and_output_is_escaped()
    {
        $data = $this->eventData();
        $data['description'] = '<b>Swimming</b>';
        $this->post('/swimming-events', $data)->assertSessionHasNoErrors();
        $event = SwimEvent::firstOrFail();
        $url = '/swimming-events/' . $event->id;
        $this->get($url . '-spring-gala')->assertOk()->assertSee('<b>Swimming</b>')->assertDontSee('<b>Swimming</b>', false);
        $this->get($url . '/edit')->assertOk()->assertSee('value="10:00"', false);
        $data['title'] = 'Relay Night';
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->get($url . '-spring-gala')->assertRedirect($url . '-relay-night');
        $this->get($url . '-relay-night')->assertOk()->assertSee('Relay Night');
        $this->delete($url)->assertRedirect(route('events.index'));
        $this->assertDatabaseCount('swim_events', 0);
    }

    public function test_invalid_fields_and_missing_foreign_keys_are_rejected()
    {
        $this->from('/swimmers/create')->post('/swimmers', [
            'first_name' => 'Lara', 'age' => 0, 'email' => 'bad', 'level' => 'unknown', 'phone' => 'abc'
        ])->assertSessionHasErrors(['last_name', 'age', 'email', 'level', 'phone']);
        $this->get('/swimmers/create')->assertOk()->assertSee('Lara')->assertSee('is-invalid');
        $this->post('/swimming-events', ['event_date' => '2027-02-31', 'start_time' => '32:61', 'capacity' => 0])
            ->assertSessionHasErrors(['title', 'event_date', 'location', 'start_time', 'capacity']);
        $this->post('/registrations', ['swimmer_id' => 99, 'swim_event_id' => 88])
            ->assertSessionHasErrors(['swimmer_id', 'swim_event_id']);
        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('swimmers', 0);
        $this->assertDatabaseCount('swim_events', 0);
    }

    public function test_full_event_allows_note_edits_and_releases_a_place_after_cancellation()
    {
        $event = SwimEvent::create($this->eventData(1));
        $first = $this->entry($this->swimmer('Ella'), $event);
        $second = $this->entry($this->swimmer('Luis'), $event);
        $this->get('/registrations/create?event=' . $event->id)->assertOk()->assertSee('name="_token"', false);
        $this->post('/registrations', $first)->assertRedirect(route('registrations.index'));
        $url = '/registrations/' . Registration::firstOrFail()->id;
        $this->get($url)->assertOk()->assertSee('Ella')->assertSee('Spring Gala');
        $this->get($url . '/edit')->assertOk()->assertSee('Current event');
        $this->post('/registrations', $first)->assertSessionHasErrors('swimmer_id');
        $this->post('/registrations', $second)->assertSessionHasErrors('swim_event_id');
        $this->put($url, $first + ['notes' => '50 m'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('registrations', $first + ['notes' => '50 m']);
        $this->get('/swimming-events')->assertSee('Full');
        $this->delete($url)->assertRedirect(route('registrations.index'));
        $this->get('/swimming-events')->assertSee('1 of 1 free');
        $this->post('/registrations', $second)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_rejected_transfers_preserve_the_original_entry_and_capacity()
    {
        $a = SwimEvent::create($this->eventData(2));
        $b = SwimEvent::create($this->eventData(1));
        $one = $this->swimmer('Max');
        $two = $this->swimmer('Mia');
        $original = $this->entry($one, $a);
        $entry = Registration::create($original);
        $other = Registration::create($this->entry($two, $a));
        $full = Registration::create($this->entry($two, $b));
        $this->put('/swimming-events/' . $a->id, $this->eventData(1))->assertSessionHasErrors('capacity');
        $this->assertEquals(2, $a->fresh()->capacity);
        $url = '/registrations/' . $entry->id;
        $this->put($url, $this->entry($one, $b))->assertSessionHasErrors('swim_event_id');
        $this->put($url, $this->entry($two, $a))->assertSessionHasErrors('swimmer_id');
        $this->assertDatabaseHas('registrations', $original);
        $full->delete();
        $this->put($url, $this->entry($one, $b))->assertSessionHasNoErrors();
        $this->assertEquals($b->id, $entry->fresh()->swim_event_id);
        $this->assertEquals(1, $a->registrations()->count());
        $this->delete('/swimmers/' . $two->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($other);
        $this->assertModelExists($b);
        $this->delete('/swimming-events/' . $b->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($entry);
        $this->assertModelExists($one);
    }

    public function test_filters_and_order_work_on_the_demo_records()
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('swimmers', 3);
        $this->get('/')->assertOk()->assertSeeInOrder(['Sprint Gala', 'Relay Night', 'Freestyle Clinic']);
        $this->get('/swimmers?sort=desc')->assertSeeInOrder(['Vella', 'Camilleri', 'Borg']);
        $this->get('/swimmers?search=Mia+Borg&level=Competitive')->assertSee('mia@example.com')->assertDontSee('ella@example.com');
        $this->get('/swimming-events?sort=title')->assertSeeInOrder(['Freestyle Clinic', 'Relay Night', 'Sprint Gala']);
        $this->get('/swimming-events?search=National')->assertSee('Sprint Gala')->assertDontSee('Relay Night');
        $event = SwimEvent::where('title', 'Sprint Gala')->firstOrFail();
        $this->get('/registrations?event=' . $event->id)->assertSee('Mia Borg')->assertDontSee('Luca Vella');
        $this->get('/registrations?sort=oldest')->assertSeeInOrder(['Mia Borg', 'Luca Vella']);
        $this->get('/swimmers?sort=invalid')->assertSessionHasErrors('sort');
    }

    public function test_home_excludes_completed_events()
    {
        $this->travelTo(now()->setTime(12, 0));
        $data = $this->eventData();
        $data['event_date'] = today()->toDateString();
        SwimEvent::create($data);
        $data['title'] = 'Afternoon swim';
        $data['start_time'] = '15:00';
        SwimEvent::create($data);
        $this->get('/')->assertOk()->assertSee('Afternoon swim')->assertDontSee('Spring Gala');
    }
}
