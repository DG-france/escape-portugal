// Shared helpers for the escapesportugal.com extract scripts: HTML entities and HTML -> plain text (line breaks kept).
export const ent = (s) => s.replace(/&#8217;|&#039;|&#39;|&#8216;|&rsquo;|&lsquo;/g, "'").replace(/&#8220;|&#8221;|&quot;|&ldquo;|&rdquo;/g, '"')
  .replace(/&#8211;|&ndash;/g, '–').replace(/&#8212;|&mdash;/g, '—').replace(/&#8230;|&hellip;/g, '…').replace(/&#038;|&amp;/g, '&')
  .replace(/&nbsp;|&#160;/g, ' ').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&#215;/g, '×');
export const text = (h) => ent(String(h).replace(/<br\s*\/?>/gi, '\n').replace(/<\/(p|li|h\d|div)>/gi, '\n').replace(/<[^>]+>/g, ' '))
  .replace(/[ \t]+/g, ' ').replace(/ *\n */g, '\n').replace(/\n{2,}/g, '\n').trim();
