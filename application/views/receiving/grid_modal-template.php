<table id="table-pr_items-modal" class="table table-striped no-margin">
<colgroup>
	<col width="25%">
	<col width="10%">
	<col width="20%">
	<col width="14%">
	<col width="16%">
	<col width="15%">
</colgroup>
<thead>
  <tr>
	<th v-for="key in columns">{{ key.label | capitalize }}</th>
  </tr>
</thead>
<tbody v-for="(entry, ii) in filteredRows" v-if ="entry['remaining_qty'] !== 0 && entry['served_status'] !== 'Complete'">
  <tr>
	<td v-for="key in columns">
		<template v-if="key.key==='item'">
			<div class="custom-content">
				<p v-text="entry['code']">&nbsp;</p>
				<p v-text="entry[key.key]">&nbsp;<p>
			</div>
		</template>
		<template v-else-if="key.key==='date_received'">
			<div class="form-group">
				<div class="input-group date dt_ndd_rsd">
					<input type="text" class="form-control" v-bind:name="entry['names']['date_received']" />
					<span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
				</div>
			</div>
		</template>
		<template v-else-if="key.key==='served'">
			<div class="form-group">
				<input type="number" v-bind:name="entry['names']['served']" class="form-control" min="0" v-bind:max="entry['remaining_qty']" step="1" value="0" />
			</div>
		</template>
		<template v-else-if="key.key==='served_status'">
			<div class="form-group">
			  <select class="form-control" v-bind:name="entry['names']['served_status']">
				<option selected disabled>---</option>
				<option value="partial">PARTIAL</option>
				<option value="complete">COMPLETE</option>
			  </select>
			</div>
		</template>
		<template v-else-if="key.key==='reference_no'">
			<div class="form-group">
				<input type="text" v-bind:name="entry['names']['reference_no']" class="form-control" />
			</div>
		</template>
		<template v-else>
			<span v-text="entry[key.key]"></span>
		</template>
	</td>
	</tr>
		<td colspan="6"><textarea v-bind:name="entry['names']['remarks']" class="form-control custom-textarea_noresize" value="" placeholder="Remarks" /></textarea></td>
	<tr>
  </tr>
</tbody>
</table>