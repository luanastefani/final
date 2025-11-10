<?php
function fmt_date($dt) {
  return (new DateTime($dt))->format('d/m/Y H:i');
}
