# Most columns are created automatically from TCA (TYPO3 13+).
# Only the inline parent pointer (passthrough) is declared here.

CREATE TABLE tx_tutorlearnsucceed_domain_model_lesson (
    tutorial int(11) unsigned DEFAULT '0' NOT NULL,
    KEY tutorial (tutorial)
);
