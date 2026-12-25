export const weekdays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

export function toInputTime(value) {
  const [clock, period] = value.split(' ');
  const [hour, minute] = clock.split(':');
  const hours = period
    ? Number(hour) % 12 + (period === 'PM' ? 12 : 0)
    : Number(hour);
  return String(hours).padStart(2, '0') + ':' + minute;
}

export function toScheduleTime(value) {
  const [hour, minute] = value.split(':');
  return (Number(hour) % 12 || 12) + ':' + minute + (Number(hour) < 12 ? ' AM' : ' PM');
}

export function displayTime(value) {
  return toScheduleTime(toInputTime(value));
}

export function compareSlots(a, b) {
  return toInputTime(a.start_time).localeCompare(toInputTime(b.start_time));
}

export function activityTone(label) {
  if (/\b(lunch|breakfast|dinner|meal|coffee)\b/i.test(label)) return 'peach';
  if (/\b(tutor|tutoring|tuition)\b/i.test(label)) return 'mint';
  if (/\b(meeting|call|appointment|sync)\b/i.test(label)) return 'rose';
  if (/\b(class|lecture|lab|seminar|[a-z]{2,6}\s?\d{3,4})\b/i.test(label)) return 'sky';
  return 'lilac';
}

export function activityStatus(slots, time) {
  const active = slots.filter(slot => toInputTime(slot.start_time) <= time && time < toInputTime(slot.end_time));
  const next = slots.find(slot => toInputTime(slot.start_time) > time);
  const status = new Map(active.map(slot => [slot.id, 'Now']));
  if (next) status.set(next.id, 'Next');
  return status;
}
