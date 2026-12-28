<?php
if ($check["verdict"] == "avoid")
{
?><span class="badge avoid">Avoid</span><?php
}
else if ($check["verdict"] == "unknown")
{
?><span class="badge unknown">Unknown</span><?php
}
else
{
?><span class="badge" style="background-color:#c8e6c9;color:#1b5e20;border-color:#2e7d32;">Safe</span><?php
}
?>
