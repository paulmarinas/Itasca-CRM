<?php

// merge clients
// @c1 is correct, @c2 is customer going away
SET @c1 = 10451, @c2 = 10457;


UPDATE activity SET act_page_id = @c1 WHERE act_page = 'Customers' AND act_page_id = @c2;

UPDATE clientcontacts SET cc_client_id = @c1 WHERE cc_client_id = @c2;
UPDATE clientlocations SET cl_client_id = @c1 WHERE cl_client_id = @c2;
UPDATE customer_series_discount SET csd_client_id = @c1 WHERE csd_client_id = @c2;
UPDATE documents SET doc_parent_id = @c1 WHERE doc_parenttype = 4 AND doc_parent_id = @c2;
UPDATE notes SET note_ref_id = @c1 WHERE note_ref_type = 'customer' AND note_ref_id = @c2;
UPDATE quotes SET quote_client_id = @c1 WHERE quote_client_id = @c2;
UPDATE wp_leads_actions SET la_client_id = @c1 WHERE la_client_id = @c2;
UPDATE wp_leads SET leads_owner_id = @c1 WHERE leads_owner_id = @c2;
UPDATE wp_leads SET leads_arch_id = @c1 WHERE leads_arch_id = @c2;
UPDATE wp_leads SET leads_gc_id = @c1 WHERE leads_gc_id = @c2;
UPDATE wp_leads_contractors SET lc_client_id = @c1 WHERE lc_client_id = @c2;
UPDATE wp_quotes SET wpq_client_id = @c1 WHERE wpq_client_id = @c2;

UPDATE clients SET client_deletedate = NOW() WHERE client_id = @c2;

SELECT * FROM clients WHERE client_id = @c2;


?>