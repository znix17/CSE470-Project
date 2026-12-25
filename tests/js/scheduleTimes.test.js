import assert from 'node:assert/strict';
import test from 'node:test';
import { activityStatus, compareSlots, displayTime, toInputTime, toScheduleTime } from '../../resources/js/scheduleTimes.js';

test('normalizes stored 12-hour and 24-hour schedule times', () => {
  const cases = [
    ['09:00', '09:00'], ['12:30', '12:30'], ['14:00', '14:00'],
    ['16:00:00', '16:00'], ['12:00 AM', '00:00'],
    ['12:00 PM', '12:00'], ['2:00 PM', '14:00'], ['9:00 AM', '09:00'],
  ];
  for (const [input, expected] of cases) {
    assert.equal(toInputTime(input), expected);
  }
});

test('sorts mixed stored formats from morning to evening', () => {
  const times = ['16:00', '9:00 AM', '12:30', '2:00 PM'];
  const sorted = times.map(start_time => ({ start_time })).sort(compareSlots);
  assert.deepEqual(sorted.map(slot => slot.start_time), ['9:00 AM', '12:30', '2:00 PM', '16:00']);
});

test('preserves every hour when editing and saving a schedule', () => {
  for (let hour = 0; hour < 24; hour++) {
    const time = String(hour).padStart(2, '0') + ':30';
    assert.equal(toInputTime(toScheduleTime(time)), time);
  }
});

test('changes Now and Next at activity boundaries, including noon', () => {
  const slots = [
    { id: 1, start_time: '11:00 AM', end_time: '12:00 PM' },
    { id: 2, start_time: '12:00', end_time: '13:00' },
  ];
  assert.equal(displayTime('13:00'), '1:00 PM');
  assert.deepEqual([...activityStatus(slots, '11:59')], [[1, 'Now'], [2, 'Next']]);
  assert.deepEqual([...activityStatus(slots, '12:00')], [[2, 'Now']]);
  assert.equal(activityStatus(slots, '13:00').size, 0);
});
