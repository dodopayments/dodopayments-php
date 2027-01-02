# Changelog

## [6.45.0](https://github.com/dodopayments/dodopayments-php/compare/v6.44.0...v6.45.0) (2027-01-02)


### Features

* the SDK needs PHP 8.3 or later. On PHP 8.1 and 8.2, Composer installs the last version that supports them ([dc8937e](https://github.com/dodopayments/dodopayments-php/commit/dc8937ee4131bdfea72401fe283c204fe004a865))

## [6.44.0](https://github.com/dodopayments/dodopayments-php/compare/v6.43.3...v6.44.0) (2027-01-02)


### Features

* **api:** list, attach and detach the customers of a discount, with $client-&gt;discounts-&gt;customers ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))
* **client:** $e-&gt;errorCode is the error code of the API, for example NOT_FOUND. It is null when the response has none. getCode() is the same as before ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))
* **client:** Clear::Field clears a field in an update. null still means that the field is not sent ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))


### Bug Fixes

* **client:** $e-&gt;body has the body of a failed request. Before, it was always null ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))
* **client:** a property with more than one possible model is an array when the API sends a type that this version does not know. Before, reading it threw an error. PHPStan at level 7 or higher can ask for a check of the type ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))
* **client:** a successful response with an empty body, or a body that is not JSON, throws an APIException. Before, it was a JsonException ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))
* **docs:** the release after this one needs PHP 8.3 or later ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))
* **docs:** the samples in the API docs show only the required parameters, and CI checks the samples in the README ([e7a0d26](https://github.com/dodopayments/dodopayments-php/commit/e7a0d26521954ccb27e1f9aaa400f6620f94c461))

## [6.43.3](https://github.com/dodopayments/dodopayments-php/compare/v6.43.2...v6.43.3) (2027-01-02)


### Bug Fixes

* **client:** a redirect to another host does not carry the API key ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** an extra query parameter replaces one of the same name. Before, both were sent ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** an ID that is empty, "." or ".." throws InvalidArgumentException before the request ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** keep the API key, the webhook key and tokens out of dumps and traces ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** new Client(environment: 'test_mode') works, and extraBodyParams are sent ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** retry connection errors and timeouts ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** the timeout option ends a request, 60 seconds by default, and 0 turns it off. Before, it had no effect. A timeout throws APITimeoutException ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** use a Retry-After header only from 0 to 60 seconds, and the normal back-off otherwise ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** use the requestOptions of the client. An option that is not set is null, and the defaults are in RequestOptions::DEFAULTS ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **client:** your own idempotency key is used. Before, the SDK replaced it ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **webhooks:** an event type that this version does not know is an UnknownWebhookEvent. Before, it got the class of another event ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))
* **webhooks:** unwrap accepts the request headers of Laravel, Symfony, WordPress and $_SERVER as they are, and a signature header that a proxy split or joined with commas ([9f5bfbe](https://github.com/dodopayments/dodopayments-php/commit/9f5bfbedcbe2d3d10c68d32fe5a3975f96af3c1b))

## [6.43.2](https://github.com/dodopayments/dodopayments-php/compare/v6.43.1...v6.43.2) (2027-01-01)


### Bug Fixes

* **client:** send the version of the SDK in the X-Stainless-Package-Version header ([9c6ede0](https://github.com/dodopayments/dodopayments-php/commit/9c6ede0d4fef7d9f2274bdaaee51dfdca9839876))

## [6.43.1](https://github.com/dodopayments/dodopayments-php/compare/v6.43.0...v6.43.1) (2027-01-01)


### Bug Fixes

* **webhooks:** unwrap always verifies the signature, and throws WebhookException when the headers or the key are missing or empty. Use unsafeUnwrap to read an event without the check ([e05af54](https://github.com/dodopayments/dodopayments-php/commit/e05af54764193418b896b7f8b739ee4dfb7079bb))


### Documentation

* name security@dodopayments.com in SECURITY.md ([e05af54](https://github.com/dodopayments/dodopayments-php/commit/e05af54764193418b896b7f8b739ee4dfb7079bb))

## [6.43.0](https://github.com/dodopayments/dodopayments-php/compare/v6.42.0...v6.43.0) (2026-12-31)


### Features

* **api:** trial dates on subscriptions, dispute list filters and network details, Google Pay button style; sync spec to prod 1.129.15 ([c9f77a9](https://github.com/dodopayments/dodopayments-php/commit/c9f77a978595d7f554f956569eee5df809f7fd78))

## [6.42.0](https://github.com/dodopayments/dodopayments-php/compare/v6.41.0...v6.42.0) (2026-12-31)


### Features

* **api:** dispute challenge, accept and evidences; stop auto-pagination from skipping the second page ([0fbe91e](https://github.com/dodopayments/dodopayments-php/commit/0fbe91edfa209d37e88e7cbb56568baf066c8a71))
* **api:** object change webhooks, payment cancel, discount reservations and session expire; sync spec to prod 1.128.19 ([cb9b17c](https://github.com/dodopayments/dodopayments-php/commit/cb9b17c12705dff54b5786fbbbe53516600d8aea))
* **api:** object change webhooks, payment cancel, discount reservations and session expire; sync spec to prod 1.128.19 ([af1f0fb](https://github.com/dodopayments/dodopayments-php/commit/af1f0fbada617e71ec6be74b57889933fa9ae109))

## [6.41.0](https://github.com/dodopayments/dodopayments-php/compare/v6.40.0...v6.41.0) (2026-12-21)


### Features

* **api:** list search, sort and filters, dispute and refund fees; sync spec to prod 1.128.10 ([2bc426b](https://github.com/dodopayments/dodopayments-php/commit/2bc426b1e8e2ea06dd75936b3bb3d8d63d4d2020))
* **api:** list search, sort and filters, dispute and refund fees; sync spec to prod 1.128.10 ([cec2996](https://github.com/dodopayments/dodopayments-php/commit/cec299613b23603703bd127a6264b46debd89295))

## [6.40.0](https://github.com/dodopayments/dodopayments-php/compare/v6.39.0...v6.40.0) (2026-12-18)


### Features

* **api:** credit auto top-up, manual entitlement grants and usage thresholds; sync spec to prod 1.128.8 ([3162a4b](https://github.com/dodopayments/dodopayments-php/commit/3162a4bd0c18ec2f18c714e46391dd7f95488834))

## [6.39.0](https://github.com/dodopayments/dodopayments-php/compare/v6.38.0...v6.39.0) (2026-12-13)


### Features

* expose GET /me as client.me.retrieve() ([e11384c](https://github.com/dodopayments/dodopayments-php/commit/e11384cbe78978ed54566b8aec1f9a580d56a101))
* expose GET /me as client.me.retrieve() ([2018572](https://github.com/dodopayments/dodopayments-php/commit/201857206bf430763fb0b2cc8dd6f7ee112c21c8))

## [6.38.0](https://github.com/dodopayments/dodopayments-php/compare/v6.37.0...v6.38.0) (2026-12-08)


### Features

* **api:** audit logs, catalog translations, brand policies; send list query filters as repeated keys ([e92f32f](https://github.com/dodopayments/dodopayments-php/commit/e92f32f56f711c2f6affe7fc760797ec3b196940))
* **api:** audit logs, catalog translations, brand policies; send list query filters as repeated keys ([041c5dc](https://github.com/dodopayments/dodopayments-php/commit/041c5dc232616d02e77a9a8966275f0b0af5af66))

## [6.37.0](https://github.com/dodopayments/dodopayments-php/compare/v6.36.0...v6.37.0) (2026-12-08)


### Features

* **client:** send an X-Idempotency-Key with each call that is not a GET ([8a19e6e](https://github.com/dodopayments/dodopayments-php/commit/8a19e6e627b4c53d7035e407477e0daa299c8168))
* **client:** send an X-Idempotency-Key with each call that is not a GET ([d582299](https://github.com/dodopayments/dodopayments-php/commit/d5822992ad7f987003a1bc4e8a849bdf4cf7a224))

## [6.36.0](https://github.com/dodopayments/dodopayments-php/compare/v6.35.0...v6.36.0) (2026-11-16)


### Features

* **api:** trial subscriptions and app installation settings; sync spec to prod 1.124.0 ([a401c53](https://github.com/dodopayments/dodopayments-php/commit/a401c531d3b95ea69bcb980347a4dabba75a4a92))
* **api:** trial subscriptions and app installation settings; sync spec to prod 1.124.0 ([b391a50](https://github.com/dodopayments/dodopayments-php/commit/b391a50186f7a6db4173da0894a12001e638c1b1))

## [6.35.0](https://github.com/dodopayments/dodopayments-php/compare/v6.34.0...v6.35.0) (2026-11-10)


### Features

* **api:** billing invoices and upcoming invoice; sync spec to prod 1.122.7 ([f4cb5ea](https://github.com/dodopayments/dodopayments-php/commit/f4cb5ea04e4a2d07ee1abb6241f879ac81dfd143))
* **api:** billing invoices and upcoming invoice; sync spec to prod 1.122.7 ([833fca5](https://github.com/dodopayments/dodopayments-php/commit/833fca50ed884d3980861583a58ad3b3e0d2599c))
* **api:** regenerate SDK from latest OpenAPI spec ([9bcb6e6](https://github.com/dodopayments/dodopayments-php/commit/9bcb6e68f1abaa2e7b5c02d4df4c133790749513))
* **api:** regenerate SDK from latest OpenAPI spec ([2a20adf](https://github.com/dodopayments/dodopayments-php/commit/2a20adf549334710f395865411068179f75e5aee))

## [6.34.0](https://github.com/dodopayments/dodopayments-php/compare/v6.33.0...v6.34.0) (2026-10-28)


### Features

* **api:** regenerate SDK from latest OpenAPI spec ([960ec3a](https://github.com/dodopayments/dodopayments-php/commit/960ec3abb7edaf67442239ee46042fe7eb9192d8))
* **api:** regenerate SDK from latest OpenAPI spec ([c88bc36](https://github.com/dodopayments/dodopayments-php/commit/c88bc36d852cb53147304211b5162c82e894cf0e))

## [6.33.0](https://github.com/dodopayments/dodopayments-php/compare/v6.32.1...v6.33.0) (2026-10-28)


### Features

* **api:** regenerate SDK from latest OpenAPI spec ([b70a400](https://github.com/dodopayments/dodopayments-php/commit/b70a400fbb4381db2f2be70268da13447e8cfd82))
* **api:** regenerate SDK from latest OpenAPI spec ([41f686c](https://github.com/dodopayments/dodopayments-php/commit/41f686cb7c41711054ebf67ec7748b145dd31452))

## [6.32.1](https://github.com/dodopayments/dodopayments-php/compare/v6.32.0...v6.32.1) (2026-10-25)


### Chores

* sync generated version strings with the latest release ([023c2c8](https://github.com/dodopayments/dodopayments-php/commit/023c2c8bfd0f0e24ef21ad8f4b883519219ce95a))
* sync generated version strings with the latest release ([84f2425](https://github.com/dodopayments/dodopayments-php/commit/84f2425956c9bcf00ad7ef8f1a037e51c6a40788))

## [6.32.0](https://github.com/dodopayments/dodopayments-php/compare/v6.31.0...v6.32.0) (2026-10-24)


### Features

* **api:** translations and locales, addon delete/unarchive, meter update, 3DS payment details ([e4df509](https://github.com/dodopayments/dodopayments-php/commit/e4df509f89804ba8c487c2bf732cfcc2fa975e0d))
* **api:** translations and locales, addon delete/unarchive, meter update, 3DS payment details ([3ca73f0](https://github.com/dodopayments/dodopayments-php/commit/3ca73f044ded1cffcfc709840268a541547a1216))

## [6.31.0](https://github.com/dodopayments/dodopayments-php/compare/v6.30.0...v6.31.0) (2026-10-21)


### Features

* **api:** payment charge type, usage flag and card details, signed invoice link tokens ([847cdff](https://github.com/dodopayments/dodopayments-php/commit/847cdff1345c3913e87b3f55fc2017bbc0b80a94))
* **api:** payment charge type, usage flag and card details, signed invoice link tokens ([d7f13ab](https://github.com/dodopayments/dodopayments-php/commit/d7f13ab9b2bb2e1238f3cf6995c18670d8e6a9ff))

## [6.30.0](https://github.com/dodopayments/dodopayments-php/compare/v6.29.2...v6.30.0) (2026-10-14)


### Features

* **api:** payment service periods, retry attempts and subscription renewal payment_id ([2083b2f](https://github.com/dodopayments/dodopayments-php/commit/2083b2fed9a7ef269e4a80ab33f1f77d62b1b127))
* **api:** payment service periods, retry attempts and subscription renewal payment_id ([286820d](https://github.com/dodopayments/dodopayments-php/commit/286820d8a8415658ba9b3e329ac438c5b6eeea6f))

## [6.29.2](https://github.com/dodopayments/dodopayments-php/compare/v6.29.1...v6.29.2) (2026-10-09)


### Bug Fixes

* **deps:** upgrade SDK toolchains (pnpm, uv, TypeScript 7, Gradle 9, okhttp 5, zod 4) and stop cursor pagination on done ([5acad15](https://github.com/dodopayments/dodopayments-php/commit/5acad15906470ca8fb66ec683a7da703a83ba265))
* **deps:** upgrade SDK toolchains (pnpm, uv, TypeScript 7, Gradle 9, okhttp 5, zod 4) and stop cursor pagination on done ([0f1273d](https://github.com/dodopayments/dodopayments-php/commit/0f1273d019da563202ff1b84ed7368108f33ea69))

## [6.29.1](https://github.com/dodopayments/dodopayments-php/compare/v6.29.0...v6.29.1) (2026-10-09)


### Bug Fixes

* **deps:** refresh generated SDK dependencies and CI action pins ([d405c87](https://github.com/dodopayments/dodopayments-php/commit/d405c87e3593f7d0e22a6dd7d6de0e75002d4f8d))
* **deps:** refresh generated SDK dependencies and CI action pins ([4a54b71](https://github.com/dodopayments/dodopayments-php/commit/4a54b71fc1dc64694545079745699259db11e77b))

## [6.29.0](https://github.com/dodopayments/dodopayments-php/compare/v6.28.0...v6.29.0) (2026-10-06)


### Features

* **api:** change-plan cancel_older_payment_link and return_url ([7e8304e](https://github.com/dodopayments/dodopayments-php/commit/7e8304ea2e17f5cc2ff210b70fcfe81accca6b50))
* **api:** change-plan cancel_older_payment_link and return_url ([7c19fcf](https://github.com/dodopayments/dodopayments-php/commit/7c19fcf57698e9ecb5789604144be21d64be4899))

## [6.28.0](https://github.com/dodopayments/dodopayments-php/compare/v6.27.0...v6.28.0) (2026-10-05)


### Features

* **api:** refund network references and subscription cancelled_by ([7326e54](https://github.com/dodopayments/dodopayments-php/commit/7326e546d3a72814c3050369e6bf2c3331fca5e2))
* **api:** refund network references and subscription cancelled_by ([38ea2ca](https://github.com/dodopayments/dodopayments-php/commit/38ea2caa5b33f3af09f80162500ceb9ab9c297db))

## [6.27.0](https://github.com/dodopayments/dodopayments-php/compare/v6.26.0...v6.27.0) (2026-09-25)


### Features

* **api:** add moderation API and multi-subscription payments ([189ecba](https://github.com/dodopayments/dodopayments-php/commit/189ecbac475ae1ffb553f0ab5eeedd8275c748e8))
* **api:** add moderation API and multi-subscription payments ([0e92968](https://github.com/dodopayments/dodopayments-php/commit/0e9296883e15206f44055e23886196ea3b8d20fd))

## [6.26.0](https://github.com/dodopayments/dodopayments-php/compare/v6.25.0...v6.26.0) (2026-09-18)


### Features

* **api:** tax id checkout flag, ledger event types, email policy fields ([f2d3cf8](https://github.com/dodopayments/dodopayments-php/commit/f2d3cf86416304efc7595a4bea997015ebe7b5e8))
* **api:** tax id checkout flag, ledger event types, email policy fields ([7892095](https://github.com/dodopayments/dodopayments-php/commit/7892095ba920156f0b1b74cd162823caaabf7460))


### Chores

* add Dependabot config for GitHub Actions ([390d1e1](https://github.com/dodopayments/dodopayments-php/commit/390d1e171976652e5804dc6092be00af819c9d74))

## [6.25.0](https://github.com/dodopayments/dodopayments-php/compare/v6.24.0...v6.25.0) (2026-09-10)


### Features

* **api:** add customer email logs ([18e1be2](https://github.com/dodopayments/dodopayments-php/commit/18e1be2388e606ae918ea240c39591099076747a))
* **api:** add customer email logs ([69cbfb6](https://github.com/dodopayments/dodopayments-php/commit/69cbfb61918d20064471008484cf68212bebbee9))

## [6.24.0](https://github.com/dodopayments/dodopayments-php/compare/v6.23.0...v6.24.0) (2026-09-01)


### Features

* **api:** add customer blocklist and manual payment retry ([e975201](https://github.com/dodopayments/dodopayments-php/commit/e9752019ca2ab2b273621387c67581d60989039a))
* **api:** add customer blocklist and manual payment retry ([61bdbc0](https://github.com/dodopayments/dodopayments-php/commit/61bdbc00f89a2daa03a5142053387ed8a3a1d90e))

## [6.23.0](https://github.com/dodopayments/dodopayments-php/compare/v6.22.0...v6.23.0) (2026-08-24)


### Features

* **api:** return checkout handles from subscription change-plan ([cba86ef](https://github.com/dodopayments/dodopayments-php/commit/cba86ef1110f34d2a3cc7aa8534bfcf3522a16ee))
* **api:** return checkout handles from subscription change-plan ([0e379c8](https://github.com/dodopayments/dodopayments-php/commit/0e379c8fb6609d9d5010ee2fd367b7363135049b))

## [6.22.0](https://github.com/dodopayments/dodopayments-php/compare/v6.21.0...v6.22.0) (2026-08-17)


### Features

* **api:** add brand archive endpoint ([c589163](https://github.com/dodopayments/dodopayments-php/commit/c5891638e08c93854b193d7e8d9981331de9613f))
* **api:** add brand archive endpoint ([30c1be3](https://github.com/dodopayments/dodopayments-php/commit/30c1be36aa138176447b797640946420c21ae6ac))

## [6.21.0](https://github.com/dodopayments/dodopayments-php/compare/v6.20.0...v6.21.0) (2026-08-13)


### Features

* **api:** add subscription pause/unpause ([75cb4e7](https://github.com/dodopayments/dodopayments-php/commit/75cb4e7914e488d9d3ce7d332aab7a616178d51d))
* **api:** add subscription pause/unpause ([3f6633a](https://github.com/dodopayments/dodopayments-php/commit/3f6633aa89a46e03c4d784b3481189d4a985df13))

## [6.20.0](https://github.com/dodopayments/dodopayments-php/compare/v6.19.0...v6.20.0) (2026-08-05)


### Features

* **api:** add addon single_quantity_price and live_tutoring tax category ([c5934a3](https://github.com/dodopayments/dodopayments-php/commit/c5934a337f8142b8d5bf0089a3a9d699e9276cd3))
* **api:** add addon single_quantity_price and live_tutoring tax category ([4f53ab8](https://github.com/dodopayments/dodopayments-php/commit/4f53ab8611c41cc4399dc9c7ae2f8c9e719a1b37))

## [6.19.0](https://github.com/dodopayments/dodopayments-php/compare/v6.18.0...v6.19.0) (2026-07-31)


### Features

* **api:** add payout webhook events and remove payment failure_details ([bc81e4b](https://github.com/dodopayments/dodopayments-php/commit/bc81e4b23bee41ab65a44deb45c4af8e37878cdf))
* **api:** add payout webhook events and remove payment failure_details ([4cf55f6](https://github.com/dodopayments/dodopayments-php/commit/4cf55f671943f6df752095da855a5b38f439ba84))

## [6.18.0](https://github.com/dodopayments/dodopayments-php/compare/v6.17.1...v6.18.0) (2026-07-24)


### Features

* **api:** add discount customers endpoints, trial support, currency options, and failure details ([d34c84d](https://github.com/dodopayments/dodopayments-php/commit/d34c84d3fa2dc86db856a738cfe5bb8bc5da6900))
* **api:** add discount customers endpoints, trial support, currency options, and failure details ([1391fdb](https://github.com/dodopayments/dodopayments-php/commit/1391fdb0f4f63c5e3adc3f8c7521af1d3029555b))

## [6.17.1](https://github.com/dodopayments/dodopayments-php/compare/v6.17.0...v6.17.1) (2026-07-09)


### Bug Fixes

* **api:** add subscription.update_payment_method webhook and payment-method fields ([f09e27b](https://github.com/dodopayments/dodopayments-php/commit/f09e27befa67b2a727b8ac13debd555cf86f9bfe))
* **api:** add subscription.update_payment_method webhook and payment-method fields ([ef569b4](https://github.com/dodopayments/dodopayments-php/commit/ef569b46771e6fc0c392f805bb65a57866cc6b12))

## [6.17.0](https://github.com/dodopayments/dodopayments-php/compare/v6.16.0...v6.17.0) (2026-07-06)


### Features

* **api:** add subscription period override fields to subscription update ([9dc01af](https://github.com/dodopayments/dodopayments-php/commit/9dc01af62bac15303a1d6c7856674ed5c85f8f92))
* **api:** add subscription period override fields to subscription update ([3f25fd5](https://github.com/dodopayments/dodopayments-php/commit/3f25fd5f1259cd1e003851d18f928ead6a13dd9e))

## [6.16.0](https://github.com/dodopayments/dodopayments-php/compare/v6.15.1...v6.16.0) (2026-07-04)


### Features

* **api:** register Feature/FeatureType models and expose customer entitlement-grants list endpoint ([f893155](https://github.com/dodopayments/dodopayments-php/commit/f8931555f9412548967eaace350bf98af35394d1))
* **api:** register Feature/FeatureType models and expose customer entitlement-grants list endpoint ([d0fc90f](https://github.com/dodopayments/dodopayments-php/commit/d0fc90ff4ad8c7ad7684111035c658e5a558cfc2))

## [6.15.1](https://github.com/dodopayments/dodopayments-php/compare/v6.15.0...v6.15.1) (2026-06-27)


### Bug Fixes

* **api:** add allow_editing_addons checkout flag and refine schema descriptions ([53d9593](https://github.com/dodopayments/dodopayments-php/commit/53d9593fe7badd4c3e2e4aadc05990e14356a64e))
* **api:** add allow_editing_addons checkout flag and refine schema descriptions ([bf36271](https://github.com/dodopayments/dodopayments-php/commit/bf36271c03fad51f27c981934ec6bc94c921b6ab))

## [6.15.0](https://github.com/dodopayments/dodopayments-php/compare/v6.14.1...v6.15.0) (2026-06-23)


### Features

* **api:** regenerate SDK from latest OpenAPI spec ([c92376c](https://github.com/dodopayments/dodopayments-php/commit/c92376c2bd2ca27c6b563463596dca65d64a0499))
* **api:** regenerate SDK from latest OpenAPI spec ([1885803](https://github.com/dodopayments/dodopayments-php/commit/18858039deec0fe80cca1e814a6709b2248223c8))

## [6.14.1](https://github.com/dodopayments/dodopayments-php/compare/v6.14.0...v6.14.1) (2026-06-18)


### Bug Fixes

* **pagination:** stop cursor auto-pagination dropping pages ([705c589](https://github.com/dodopayments/dodopayments-php/commit/705c5896fbded800c4a71c8d7069a7757f9833c2))
* **pagination:** stop cursor auto-pagination dropping pages ([ba22bd7](https://github.com/dodopayments/dodopayments-php/commit/ba22bd7c4b8ad118cdd12d755a6fee77f2273a7a))


### Chores

* restore release-please-owned files from main ([7c6132f](https://github.com/dodopayments/dodopayments-php/commit/7c6132fdf8783d4e333b869f45fd722b235c949e))

## [6.14.0](https://github.com/dodopayments/dodopayments-php/compare/v6.13.0...v6.14.0) (2026-06-16)


### Features

* **api:** add tax_id_business_name and tax_id_format_name to CalculateSessionResponse ([96dece0](https://github.com/dodopayments/dodopayments-php/commit/96dece0b34d56044e876302eb5d8f90664b2e9bb))

## [6.12.0](https://github.com/dodopayments/dodopayments-php/compare/v6.11.0...v6.12.0) (2026-06-13)


### Features

* **spec:** update OpenAPI to 1.104.0 — product localized prices ([5b0cfc7](https://github.com/dodopayments/dodopayments-php/commit/5b0cfc7e281c48341bf8e246bf315990f74efece))
* **spec:** update OpenAPI to 1.104.0 — product localized prices ([9fa62ef](https://github.com/dodopayments/dodopayments-php/commit/9fa62ef8b0060554b465d4da63f1314d881aaaa4))
* **spec:** update OpenAPI to 1.104.0 — product localized prices ([#112](https://github.com/dodopayments/dodopayments-php/issues/112)) ([5b0cfc7](https://github.com/dodopayments/dodopayments-php/commit/5b0cfc7e281c48341bf8e246bf315990f74efece))

## [6.8.1](https://github.com/dodopayments/dodopayments-php/compare/v6.8.0...v6.8.1) (2026-06-01)


### Features

* **api:** regenerate SDK from latest OpenAPI spec ([5d9413e](https://github.com/dodopayments/dodopayments-php/commit/5d9413e17543be00c829e13764724712c6b5eb76))


### Chores

* release 6.8.1 ([a4aefb2](https://github.com/dodopayments/dodopayments-php/commit/a4aefb2312ac6ab0561fa0fae72cbec676db665f))

## 6.8.0 (2026-05-21)

Full Changelog: [v6.7.2...v6.8.0](https://github.com/dodopayments/dodopayments-php/compare/v6.7.2...v6.8.0)

### Features

* **api:** fixed a breaking modal change ([e405dc1](https://github.com/dodopayments/dodopayments-php/commit/e405dc17c3968f16d82e2ab0f962aecbda2f2e90))
* **api:** stainless fixes ([7bff48f](https://github.com/dodopayments/dodopayments-php/commit/7bff48f8ef0e9da6c3d3394b133751584c1ece8b))
* **api:** updated openapi spec to v1.99.0 and added missing endpoints as well ([441b415](https://github.com/dodopayments/dodopayments-php/commit/441b415af5c0c0765bdd11028375dc433d3129c6))

## 6.7.2 (2026-05-14)

Full Changelog: [v6.7.1...v6.7.2](https://github.com/dodopayments/dodopayments-php/compare/v6.7.1...v6.7.2)

### Features

* **api:** manual updates ([46713eb](https://github.com/dodopayments/dodopayments-php/commit/46713eba1bfad9e2446ba0e9ac39888000e05ad4))
* **api:** updated openapi spec to 1.98.0 ([44e2a52](https://github.com/dodopayments/dodopayments-php/commit/44e2a52e1c9f8bb25f3a598bd3f2f2eeb69acab8))
* **api:** updated openapi spec to v1.97.10 ([2bc6df5](https://github.com/dodopayments/dodopayments-php/commit/2bc6df5cfdac02fb89579768197dd544cf628116))


### Bug Fixes

* guzzle requires special handling to enable streaming ([21d11ad](https://github.com/dodopayments/dodopayments-php/commit/21d11adfc8e958c6678b414ddb9b909093ce7730))

## 6.7.1 (2026-05-06)

Full Changelog: [v6.7.0...v6.7.1](https://github.com/dodopayments/dodopayments-php/compare/v6.7.0...v6.7.1)

### Bug Fixes

* **release:** use canonical GitHub URL in Packagist publish script ([c9cc869](https://github.com/dodopayments/dodopayments-php/commit/c9cc869610b118b42a4e908e8a34b62a202c924e))

## 6.7.0 (2026-05-04)

Full Changelog: [v6.6.0...v6.7.0](https://github.com/dodopayments/dodopayments-php/compare/v6.6.0...v6.7.0)

### Features

* **api:** update openapi spec ([4d3e2ba](https://github.com/dodopayments/dodopayments-php/commit/4d3e2ba03be4b3429838d99572cf7e5bb9dc9547))

## 6.6.0 (2026-04-30)

Full Changelog: [v6.5.0...v6.6.0](https://github.com/dodopayments/dodopayments-php/compare/v6.5.0...v6.6.0)

### Features

* **api:** added more models to make the dx easy ([f04966d](https://github.com/dodopayments/dodopayments-php/commit/f04966d4d55e1616f9b18e8a8b868bff340a29fd))
* **api:** updated openapi spec to v1.97.5 ([1823908](https://github.com/dodopayments/dodopayments-php/commit/18239082087966f22dedba01d119cad35442c568))

## 6.5.0 (2026-04-28)

Full Changelog: [v6.4.1...v6.5.0](https://github.com/dodopayments/dodopayments-php/compare/v6.4.1...v6.5.0)

### Features

* support setting headers via env ([f2eac9b](https://github.com/dodopayments/dodopayments-php/commit/f2eac9b23c950ac949c59f8aa3ffabda50422538))


### Bug Fixes

* revert enum parsing change that lead to unconditional failure ([9208ff5](https://github.com/dodopayments/dodopayments-php/commit/9208ff579a0122e72a4c9466109c30b30d07d31c))

## 6.4.1 (2026-04-18)

Full Changelog: [v6.4.0...v6.4.1](https://github.com/dodopayments/dodopayments-php/compare/v6.4.0...v6.4.1)

### Bug Fixes

* **client:** resolve serialization issue with unions and enums ([e81bf7a](https://github.com/dodopayments/dodopayments-php/commit/e81bf7a1e28aad642fb63317bbeb86e80b27e33c))
* populate enum-typed properties with enum instances ([f790f22](https://github.com/dodopayments/dodopayments-php/commit/f790f22482808614eb6ee11f740bc9b524e7aea9))


### Chores

* **tests:** bump steady to v0.22.1 ([45b9e67](https://github.com/dodopayments/dodopayments-php/commit/45b9e67bb63c2db700d40c10b62b4abe13c6978d))

## 6.4.0 (2026-04-14)

Full Changelog: [v6.3.0...v6.4.0](https://github.com/dodopayments/dodopayments-php/compare/v6.3.0...v6.4.0)

### Features

* **api:** update openapi spec to v1.95.3 ([6221de1](https://github.com/dodopayments/dodopayments-php/commit/6221de1df3d6140b71ee77dc5e1d8b97ab9f7bb9))


### Bug Fixes

* **client:** properly generate file params ([69b58a0](https://github.com/dodopayments/dodopayments-php/commit/69b58a098999a0655610f824f3ab87251077387a))

## 6.3.0 (2026-04-08)

Full Changelog: [v6.2.0...v6.3.0](https://github.com/dodopayments/dodopayments-php/compare/v6.2.0...v6.3.0)

### Features

* **api:** updated openapi spec to v1.94.2 ([4f1352f](https://github.com/dodopayments/dodopayments-php/commit/4f1352fa2906cf326116dc8bb4018a850362bdab))

## 6.2.0 (2026-04-01)

Full Changelog: [v6.1.1...v6.2.0](https://github.com/dodopayments/dodopayments-php/compare/v6.1.1...v6.2.0)

### Features

* **api:** updated openapi spec to v1.93.0 ([1e46829](https://github.com/dodopayments/dodopayments-php/commit/1e46829d93b47a6aeb3850ac3095236f937f74d3))


### Chores

* **tests:** bump steady to v0.20.1 ([c6e4fa0](https://github.com/dodopayments/dodopayments-php/commit/c6e4fa05cd713d24244adc0310c773f1f66163c8))
* **tests:** bump steady to v0.20.2 ([3696156](https://github.com/dodopayments/dodopayments-php/commit/3696156c3927211c82dd8fbafb8d3eaead743ef8))

## 6.1.1 (2026-03-27)

Full Changelog: [v6.1.0...v6.1.1](https://github.com/dodopayments/dodopayments-php/compare/v6.1.0...v6.1.1)

### Chores

* **internal:** update multipart form array serialization ([81ef760](https://github.com/dodopayments/dodopayments-php/commit/81ef760621886dcc6a99264713124b7afa87c1f6))

## 6.1.0 (2026-03-25)

Full Changelog: [v6.0.0...v6.1.0](https://github.com/dodopayments/dodopayments-php/compare/v6.0.0...v6.1.0)

### Features

* **api:** added cancel change plan endpoint ([afa7f4b](https://github.com/dodopayments/dodopayments-php/commit/afa7f4b44785d792d16796277886775ab1008dd2))
* **api:** manual updates ([52311f7](https://github.com/dodopayments/dodopayments-php/commit/52311f7c05708a6a5fedd4883c26e45ed2adb509))
* **api:** updated openapi spec to 1.92.1 ([cd93f53](https://github.com/dodopayments/dodopayments-php/commit/cd93f5322555b18f359eb8de5d9cfc64e670e1e4))
* **api:** updated openapi spec to v1.92.3 ([a0643e7](https://github.com/dodopayments/dodopayments-php/commit/a0643e72ade3427073ed9c2ad18c5f3b95082a3e))


### Chores

* **tests:** bump steady to v0.19.6 ([b412cc7](https://github.com/dodopayments/dodopayments-php/commit/b412cc7a9ec3eaa7f0423d60e14d25d2dd4cfc3f))
* **tests:** bump steady to v0.19.7 ([8c748d1](https://github.com/dodopayments/dodopayments-php/commit/8c748d1adbcff1bac566ea66462347f15cfef379))

## 6.0.0 (2026-03-21)

Full Changelog: [v5.9.2...v6.0.0](https://github.com/dodopayments/dodopayments-php/compare/v5.9.2...v6.0.0)

### ⚠ BREAKING CHANGES

* remove unused webhook params

### Bug Fixes

* remove unused webhook params ([6aee4e4](https://github.com/dodopayments/dodopayments-php/commit/6aee4e4c078380b63524fa58e9c64179c6ffb215))


### Chores

* **internal:** tweak CI branches ([145fd54](https://github.com/dodopayments/dodopayments-php/commit/145fd54ccc52ab1e5913ff738ac9c4879713d508))
* **tests:** bump steady to v0.19.4 ([cf92857](https://github.com/dodopayments/dodopayments-php/commit/cf92857aa289e1ba3ac26eb77fa0305c869e070e))
* **tests:** bump steady to v0.19.5 ([07614e4](https://github.com/dodopayments/dodopayments-php/commit/07614e44c836eda8987e6081773e1addc1ba3701))


### Refactors

* **tests:** switch from prism to steady ([7f8e403](https://github.com/dodopayments/dodopayments-php/commit/7f8e403a8c16738a27fd8f64b50f15fa809435ee))

## 5.9.2 (2026-03-06)

Full Changelog: [v5.9.1...v5.9.2](https://github.com/dodopayments/dodopayments-php/compare/v5.9.1...v5.9.2)

### Chores

* **test:** do not count install time for mock server timeout ([5ab71af](https://github.com/dodopayments/dodopayments-php/commit/5ab71af05aa1519dc54c03704c482e46aec2a924))

## 5.9.1 (2026-03-05)

Full Changelog: [v5.9.0...v5.9.1](https://github.com/dodopayments/dodopayments-php/compare/v5.9.0...v5.9.1)

### Bug Fixes

* add missing requestOptions parameter to Client constructor ([268e803](https://github.com/dodopayments/dodopayments-php/commit/268e80310aba46d052c27613ea908e989fe59c7c))

## 5.9.0 (2026-03-05)

Full Changelog: [v5.8.1...v5.9.0](https://github.com/dodopayments/dodopayments-php/compare/v5.8.1...v5.9.0)

### Features

* **api:** updated openapi spec to v1.87.0 ([b5841ff](https://github.com/dodopayments/dodopayments-php/commit/b5841ffe5e65922719d3eaa9ffceaedd7f5f2eda))

## 5.8.1 (2026-03-03)

Full Changelog: [v5.8.0...v5.8.1](https://github.com/dodopayments/dodopayments-php/compare/v5.8.0...v5.8.1)

### Chores

* **internal:** codegen related update ([b30329a](https://github.com/dodopayments/dodopayments-php/commit/b30329a3abb4a1a3d49aa6f38cc90f38215f0c3a))

## 5.8.0 (2026-03-01)

Full Changelog: [v5.7.1...v5.8.0](https://github.com/dodopayments/dodopayments-php/compare/v5.7.1...v5.8.0)

### Features

* **api:** added more models ([6f53a5c](https://github.com/dodopayments/dodopayments-php/commit/6f53a5cf5e41f7a10b0cfae95f24b8a95e5337d6))
* **api:** updated to openapi spec v1.86.0 ([a6ee372](https://github.com/dodopayments/dodopayments-php/commit/a6ee372ce313f9d3ff870464941c9546b278fa52))

## 5.7.1 (2026-02-27)

Full Changelog: [v5.7.0...v5.7.1](https://github.com/dodopayments/dodopayments-php/compare/v5.7.0...v5.7.1)

### Chores

* **internal:** upgrade phpunit ([2132fd6](https://github.com/dodopayments/dodopayments-php/commit/2132fd659d7a3b73738c126462d0411d0a431255))

## 5.7.0 (2026-02-20)

Full Changelog: [v5.6.0...v5.7.0](https://github.com/dodopayments/dodopayments-php/compare/v5.6.0...v5.7.0)

### Features

* **api:** updated openapi spec to v1.84.0 ([03dbce8](https://github.com/dodopayments/dodopayments-php/commit/03dbce84ff3296b037a80f4897c57798b760c652))


### Chores

* **release:** add packagist trigger on published release ([41adac8](https://github.com/dodopayments/dodopayments-php/commit/41adac85c2b0be7edc1407895e2d859c9ac76b97))
* update mock server docs ([8a5cb20](https://github.com/dodopayments/dodopayments-php/commit/8a5cb2016da5b4d18fbc6a75089642f668b5eb15))

## 5.6.0 (2026-02-08)

Full Changelog: [v5.5.0...v5.6.0](https://github.com/dodopayments/dodopayments-php/compare/v5.5.0...v5.6.0)

### Features

* **api:** updated openapi spec to v1.81.0 ([cc3a0a6](https://github.com/dodopayments/dodopayments-php/commit/cc3a0a68144038a88070a21e750f91f128bed66a))

## 5.5.0 (2026-02-06)

Full Changelog: [v5.4.0...v5.5.0](https://github.com/dodopayments/dodopayments-php/compare/v5.4.0...v5.5.0)

### Features

* use `$_ENV` aware getenv helper ([be1e669](https://github.com/dodopayments/dodopayments-php/commit/be1e6691be65f9de47df9a750d7966624f0d18fe))


### Chores

* **internal:** php cs fixer should not be memory limited ([b649475](https://github.com/dodopayments/dodopayments-php/commit/b649475b19f4608d849cb9c6946e6eda23649360))

## 5.4.0 (2026-02-02)

Full Changelog: [v5.3.0...v5.4.0](https://github.com/dodopayments/dodopayments-php/compare/v5.3.0...v5.4.0)

### Features

* **api:** updated openapi spec for v1.78.1 ([09fe16e](https://github.com/dodopayments/dodopayments-php/commit/09fe16e856a968e673f0611589fd8a94edac80a9))


### Bug Fixes

* used redirect count instead of retry count in base client ([4365e3b](https://github.com/dodopayments/dodopayments-php/commit/4365e3bfed532b81f63c40f521e8a24b83f2e489))


### Chores

* **internal:** ignore stainless-internal artifacts ([e39f12f](https://github.com/dodopayments/dodopayments-php/commit/e39f12f1c11954bae82d24c8de5726d3c93260bd))

## 5.3.0 (2026-01-23)

Full Changelog: [v5.2.0...v5.3.0](https://github.com/dodopayments/dodopayments-php/compare/v5.2.0...v5.3.0)

### Features

* **api:** updated openapi spec to v1.75.0 ([239b6b3](https://github.com/dodopayments/dodopayments-php/commit/239b6b35c83c2c587727fc15e8f988dd569d1af3))

## 5.2.0 (2026-01-21)

Full Changelog: [v5.1.0...v5.2.0](https://github.com/dodopayments/dodopayments-php/compare/v5.1.0...v5.2.0)

### Features

* **api:** updated openapi spec to v1.74.0 ([09e58af](https://github.com/dodopayments/dodopayments-php/commit/09e58af5f2ed78af3d15115e9125ce047196cb16))


### Chores

* **internal:** update phpstan comments ([81b837d](https://github.com/dodopayments/dodopayments-php/commit/81b837d18aa9ff54d12ca3a5bc5ed550e9f3a2a1))

## 5.1.0 (2026-01-20)

Full Changelog: [v5.0.1...v5.1.0](https://github.com/dodopayments/dodopayments-php/compare/v5.0.1...v5.1.0)

### Features

* **api:** update openapi spec to v1.73.0 ([d7d8034](https://github.com/dodopayments/dodopayments-php/commit/d7d8034706232d001ab600db6c9e863a6b099819))


### Chores

* **internal:** minor test script reformatting ([4bd5b90](https://github.com/dodopayments/dodopayments-php/commit/4bd5b90468aa32dcb27aa4320dbae61d454b9b7b))
* **internal:** update `actions/checkout` version ([87585c6](https://github.com/dodopayments/dodopayments-php/commit/87585c6fac543d80ad0c800bbfd05b58da11439b))

## 5.0.1 (2026-01-15)

Full Changelog: [v5.0.0...v5.0.1](https://github.com/dodopayments/dodopayments-php/compare/v5.0.0...v5.0.1)

### Bug Fixes

* add missing Util import, update package version in header and remove invalid code ([55e8961](https://github.com/dodopayments/dodopayments-php/commit/55e896122b2cff6bc70b7614530679520a7bc6a9))

## 5.0.0 (2026-01-15)

Full Changelog: [v4.6.0...v5.0.0](https://github.com/dodopayments/dodopayments-php/compare/v4.6.0...v5.0.0)

### ⚠ BREAKING CHANGES

* replace special flag type `omittable` with just `null`

### Features

* replace special flag type `omittable` with just `null` ([4a6494c](https://github.com/dodopayments/dodopayments-php/commit/4a6494c6fa536c8fe2435d15acdbc11157ed0ef5))


### Bug Fixes

* typos in README.md ([8a87979](https://github.com/dodopayments/dodopayments-php/commit/8a87979d835677a7469fd280e82f455193b2893d))


### Chores

* add git attributes and composer lock file ([7b8c11a](https://github.com/dodopayments/dodopayments-php/commit/7b8c11a998bc30cb4c9217e6b4eb57518ad2655e))
* **internal:** add a basic client test ([6a8b8e9](https://github.com/dodopayments/dodopayments-php/commit/6a8b8e9d04b19cab490894b658e16522b59d1927))
* **internal:** codegen related update ([d1a3304](https://github.com/dodopayments/dodopayments-php/commit/d1a33043acd18320ff06bb9e350a0e5ed2e6eed0))
* **internal:** codegen related update ([0d4b8af](https://github.com/dodopayments/dodopayments-php/commit/0d4b8afcd9d2134d0da96aef4a0e17f60f4a9cd9))
* **internal:** codegen related update ([e6ca156](https://github.com/dodopayments/dodopayments-php/commit/e6ca156fd1932b286262370055abf5ffc8c9189f))
* **internal:** codegen related update ([025ae1d](https://github.com/dodopayments/dodopayments-php/commit/025ae1da692c4d2edb57a631f927b28bed50e57a))
* **internal:** version bump ([f613018](https://github.com/dodopayments/dodopayments-php/commit/f613018ee7eda562661573f1cc2462a4ef2b826a))
* **readme:** remove beta warning now that we're in ga ([8c4f88e](https://github.com/dodopayments/dodopayments-php/commit/8c4f88eb55e1a8e09b04ca3945209de57ad0f018))

## 4.6.0 (2026-01-08)

Full Changelog: [v4.5.0...v4.6.0](https://github.com/dodopayments/dodopayments-php/compare/v4.5.0...v4.6.0)

### Features

* simplify and make the phpstan types more consistent ([e72aada](https://github.com/dodopayments/dodopayments-php/commit/e72aada1b4a6892940394efdc6c389c416781ae3))

## 4.5.0 (2026-01-07)

Full Changelog: [v4.4.0...v4.5.0](https://github.com/dodopayments/dodopayments-php/compare/v4.4.0...v4.5.0)

### Features

* **api:** updated openapi spec to v1.70.0 ([b47db90](https://github.com/dodopayments/dodopayments-php/commit/b47db90b7e6f1c5c1c7a6b6911f5c2c627623a97))


### Chores

* **internal:** codegen related update ([a665d52](https://github.com/dodopayments/dodopayments-php/commit/a665d52d2c385277b31c1597516f1b17e5d640a4))
* **internal:** refactor auth by moving concern from base client into client ([a615f12](https://github.com/dodopayments/dodopayments-php/commit/a615f12b16454bec96e6b36c4e9f697669b4bc16))

## 4.4.0 (2025-12-23)

Full Changelog: [v4.3.0...v4.4.0](https://github.com/dodopayments/dodopayments-php/compare/v4.3.0...v4.4.0)

### Features

* **api:** manual updates ([ec132cb](https://github.com/dodopayments/dodopayments-php/commit/ec132cb491064ab39f0551e551a2fb5f645d91c0))

## 4.3.0 (2025-12-23)

Full Changelog: [v4.2.0...v4.3.0](https://github.com/dodopayments/dodopayments-php/compare/v4.2.0...v4.3.0)

### Features

* **api:** manual updates ([5ef7f7b](https://github.com/dodopayments/dodopayments-php/commit/5ef7f7b18788031c016d8c3f35b577daae333895))

## 4.2.0 (2025-12-19)

Full Changelog: [v4.1.2...v4.2.0](https://github.com/dodopayments/dodopayments-php/compare/v4.1.2...v4.2.0)

### Features

* **api:** updated openapi spec to v1.68.4 ([cad6363](https://github.com/dodopayments/dodopayments-php/commit/cad63631fbfd9baca21e6effd7351c7a63c5fff6))

## 4.1.2 (2025-12-19)

Full Changelog: [v4.1.1...v4.1.2](https://github.com/dodopayments/dodopayments-php/compare/v4.1.1...v4.1.2)

### Bug Fixes

* **Client:** comment out calls to non-existing methods in __construct ([d567562](https://github.com/dodopayments/dodopayments-php/commit/d567562a76563ada0d633bce8b2f1ece5c262bd8))
* handle plaintext responses when decoding for APIStatusException ([e9e6051](https://github.com/dodopayments/dodopayments-php/commit/e9e6051d59fcb76cef358a6976999c6f4d4d2f36))

## 4.1.1 (2025-12-19)

Full Changelog: [v4.1.0...v4.1.1](https://github.com/dodopayments/dodopayments-php/compare/v4.1.0...v4.1.1)

### Chores

* **internal:** codegen related update ([cf689da](https://github.com/dodopayments/dodopayments-php/commit/cf689da8ee2924d4ff837460332b3f5426fee8cd))
* **internal:** codegen related update ([5d18687](https://github.com/dodopayments/dodopayments-php/commit/5d18687bd8ce2ad009a1a2166511e519f8cff0cf))

## 4.1.0 (2025-12-18)

Full Changelog: [v4.0.0...v4.1.0](https://github.com/dodopayments/dodopayments-php/compare/v4.0.0...v4.1.0)

### Features

* improved phpstan type annotations ([984ea6b](https://github.com/dodopayments/dodopayments-php/commit/984ea6bea24fa3064d4ed6a28365184fd39b4d5e))


### Chores

* **internal:** codegen related update ([cf666be](https://github.com/dodopayments/dodopayments-php/commit/cf666be22cc69cce2179ae37368d61cdd65e0f09))
* **internal:** codegen related update ([f986322](https://github.com/dodopayments/dodopayments-php/commit/f986322a96ebf880d812f371c498022c94ff8485))

## 4.0.0 (2025-12-17)

Full Changelog: [v3.7.0...v4.0.0](https://github.com/dodopayments/dodopayments-php/compare/v3.7.0...v4.0.0)

### ⚠ BREAKING CHANGES

* use aliases for phpstan types

### Features

* use aliases for phpstan types ([82156db](https://github.com/dodopayments/dodopayments-php/commit/82156dbd9c982bb951419065115667f588a450d6))


### Bug Fixes

* support arrays in query param construction ([24ea3b8](https://github.com/dodopayments/dodopayments-php/commit/24ea3b8f6223955116f5264316b87cc13966e441))

## 3.7.0 (2025-12-16)

Full Changelog: [v3.6.0...v3.7.0](https://github.com/dodopayments/dodopayments-php/compare/v3.6.0...v3.7.0)

### Features

* **api:** updated openapi spec to 1.67.0 ([4087bd3](https://github.com/dodopayments/dodopayments-php/commit/4087bd34e5a0f521d692a25a9e1c9346e74ba09c))

## 3.6.0 (2025-12-12)

Full Changelog: [v3.5.0...v3.6.0](https://github.com/dodopayments/dodopayments-php/compare/v3.5.0...v3.6.0)

### Features

* add idempotency header support ([5b8ce1f](https://github.com/dodopayments/dodopayments-php/commit/5b8ce1fc46627b287ecdb6575cd121082d1791c8))
* **api:** manual updates ([0f7116d](https://github.com/dodopayments/dodopayments-php/commit/0f7116d35047278096d03175d303cb5513a5f8e1))


### Chores

* **internal:** codegen related update ([aa3bcee](https://github.com/dodopayments/dodopayments-php/commit/aa3bceef9a090db64a5205ad5e346defaa9cada5))
* **internal:** codegen related update ([7f77a66](https://github.com/dodopayments/dodopayments-php/commit/7f77a66699e0874a997ab215beace7cdf36cd2da))

## 3.5.0 (2025-12-11)

Full Changelog: [v3.4.0...v3.5.0](https://github.com/dodopayments/dodopayments-php/compare/v3.4.0...v3.5.0)

### ⚠ BREAKING CHANGES

* use camel casing for all class properties

### Features

* add `BaseResponse` class for accessing raw responses ([4bff2da](https://github.com/dodopayments/dodopayments-php/commit/4bff2da4e6738cfec94c74560e843b94a6d499cd))
* split out services into normal & raw types ([b704b39](https://github.com/dodopayments/dodopayments-php/commit/b704b391282587e55b580f30a5477b7ba77b9987))
* support unwrapping envelopes ([5e00fc2](https://github.com/dodopayments/dodopayments-php/commit/5e00fc205d91db2a51909eace98707bbd7300ce1))
* use camel casing for all class properties ([ad5812f](https://github.com/dodopayments/dodopayments-php/commit/ad5812f5e3b6635f68f50c65aae437993a67f0df))


### Bug Fixes

* a number of serialization errors ([759ca2d](https://github.com/dodopayments/dodopayments-php/commit/759ca2d55c9455cd534440d0cda476a1794e74cf))
* correctly serialize dates ([7c8d49c](https://github.com/dodopayments/dodopayments-php/commit/7c8d49c16ca0881c1b86ceb682234a4db9859ed0))
* remove duplicate types ([78c6834](https://github.com/dodopayments/dodopayments-php/commit/78c6834a789175e965b83cd76d6dd393e96104ac))


### Chores

* ensure constant values are marked as optional in array types ([b1e78ba](https://github.com/dodopayments/dodopayments-php/commit/b1e78bacfd274132a56413c4173f0c299d7dc3c2))
* **internal:** improve pagination tests ([72a51e7](https://github.com/dodopayments/dodopayments-php/commit/72a51e7ba1e5ea785e5c812d8ed08a65f5974926))
* switch from `#[Api(optional: true|false)]` to `#[Required]|#[Optional]` for annotations ([8213bfc](https://github.com/dodopayments/dodopayments-php/commit/8213bfcde1cd84c9347796bd464bc584ca16935c))
* use `$self = clone $this;` instead of `$obj = clone $this;` ([7dc5092](https://github.com/dodopayments/dodopayments-php/commit/7dc5092f13fba613d3cab6eae427c71ab942766f))

## 3.4.0 (2025-12-08)

Full Changelog: [v3.3.0...v3.4.0](https://github.com/dodopayments/dodopayments-php/compare/v3.3.0...v3.4.0)

### Features

* **api:** updated openapi spec to v1.66.1 ([f79b584](https://github.com/dodopayments/dodopayments-php/commit/f79b584e55c3a08f4a92238ec1e97632d52ac1a0))

## 3.3.0 (2025-12-06)

Full Changelog: [v3.2.0...v3.3.0](https://github.com/dodopayments/dodopayments-php/compare/v3.2.0...v3.3.0)

### Features

* allow both model class instances and arrays in setters ([6724820](https://github.com/dodopayments/dodopayments-php/commit/672482081d2c9cc86fe781b68162ee984ae3efdf))
* better support for pagination mechanisms ([cc2ae7e](https://github.com/dodopayments/dodopayments-php/commit/cc2ae7ea64a5459a738734344ee0fa2ab0d97d4c))


### Bug Fixes

* phpStan linter errors ([4c8b203](https://github.com/dodopayments/dodopayments-php/commit/4c8b203b54d1332d1c29f27676bb71fded0e5751))


### Chores

* be more targeted in suppressing superfluous linter warnings ([99360df](https://github.com/dodopayments/dodopayments-php/commit/99360df4b0e6ecb3b547681c47b8db91e7ace533))
* **client:** refactor error type constructors ([ac0806a](https://github.com/dodopayments/dodopayments-php/commit/ac0806a8c57cd58b9b7ebaaa784542d6718ace60))
* formatting ([3d08197](https://github.com/dodopayments/dodopayments-php/commit/3d0819747df6655a31f27f1d706fc09f498d1b2c))
* **internal:** use single quote instead of double quote string ([7406d5c](https://github.com/dodopayments/dodopayments-php/commit/7406d5cb420b822253650cff4f886d870232a018))
* use non-trivial test assertions ([1c5eecc](https://github.com/dodopayments/dodopayments-php/commit/1c5eecc43574be284431f33dc375b68ae55e1a65))
* use single quote strings ([0aa11fa](https://github.com/dodopayments/dodopayments-php/commit/0aa11fa6b4dfe44b1742a3cea151ea5f2c17fb14))

## 3.2.0 (2025-11-17)

Full Changelog: [v3.1.0...v3.2.0](https://github.com/dodopayments/dodopayments-php/compare/v3.1.0...v3.2.0)

### Features

* **api:** updated openapi spec to v1.61.5 ([b4d5834](https://github.com/dodopayments/dodopayments-php/commit/b4d5834038a98465ea3c390d1e40dc3e8d0c0247))

## 3.1.0 (2025-11-14)

Full Changelog: [v3.0.1...v3.1.0](https://github.com/dodopayments/dodopayments-php/compare/v3.0.1...v3.1.0)

### Features

* **api:** added update payment method and updated openapi spec to v1.60.0 ([14de838](https://github.com/dodopayments/dodopayments-php/commit/14de838a5f60ef74f862dcf084585d144d96d266))

## 3.0.1 (2025-11-13)

Full Changelog: [v3.0.0...v3.0.1](https://github.com/dodopayments/dodopayments-php/compare/v3.0.0...v3.0.1)

### Bug Fixes

* rename invalid types ([6c02e49](https://github.com/dodopayments/dodopayments-php/commit/6c02e49ee358a927491005323e70ea32bf1d2097))


### Chores

* **internal:** codegen related update ([afc0132](https://github.com/dodopayments/dodopayments-php/commit/afc013212ccd07e313347a25f23dc4743f1affba))

## 3.0.0 (2025-11-12)

Full Changelog: [v2.1.2...v3.0.0](https://github.com/dodopayments/dodopayments-php/compare/v2.1.2...v3.0.0)

### ⚠ BREAKING CHANGES

* **client:** redesign methods

### Features

* **client:** redesign methods ([e3450b3](https://github.com/dodopayments/dodopayments-php/commit/e3450b3ca12521f45432fe07a86497d9d2018ac1))

## 2.1.2 (2025-11-05)

Full Changelog: [v2.1.1...v2.1.2](https://github.com/dodopayments/dodopayments-php/compare/v2.1.1...v2.1.2)

### Bug Fixes

* ensure auth methods return non-nullable arrays ([66e1b0a](https://github.com/dodopayments/dodopayments-php/commit/66e1b0a838df0f7a3eb5c940fb7b9b512ef23c2f))


### Chores

* **client:** send metadata headers ([eeb8e64](https://github.com/dodopayments/dodopayments-php/commit/eeb8e648b1702a7b4d63741fdc6cb43ce32eabf9))
* use pascal case for phpstan typedefs ([c53f3d4](https://github.com/dodopayments/dodopayments-php/commit/c53f3d43609e2233acfeeabb8f41b779e42fb3a1))

## 2.1.1 (2025-10-29)

Full Changelog: [v2.1.0...v2.1.1](https://github.com/dodopayments/dodopayments-php/compare/v2.1.0...v2.1.1)

### Features

* **api:** updated openapi spec to v1.56.3 ([0d88a25](https://github.com/dodopayments/dodopayments-php/commit/0d88a254bfc75e01c3b0015b4f56ff483a63aade))

## 2.1.0 (2025-10-27)

Full Changelog: [v2.0.0...v2.1.0](https://github.com/dodopayments/dodopayments-php/compare/v2.0.0...v2.1.0)

### Features

* **api:** updated to openapi spec v1.56.0 ([4aeeade](https://github.com/dodopayments/dodopayments-php/commit/4aeeade34bdde474ddfac0d761745b7ad0347503))

## 2.0.0 (2025-10-25)

Full Changelog: [v1.55.7...v2.0.0](https://github.com/dodopayments/dodopayments-php/compare/v1.55.7...v2.0.0)

### ⚠ BREAKING CHANGES

* remove confusing `toArray()` alias to `__serialize()` in favour of `toProperties()`

### Features

* **api:** added unwrap functions for webhooks ([53c402b](https://github.com/dodopayments/dodopayments-php/commit/53c402b44cd39d48f56bba425bd4ce882ef01ee9))
* remove confusing `toArray()` alias to `__serialize()` in favour of `toProperties()` ([fff4e65](https://github.com/dodopayments/dodopayments-php/commit/fff4e65beefab2b9de15356364c54826b9d9b890))

## 1.55.7 (2025-10-17)

Full Changelog: [v1.54.0...v1.55.7](https://github.com/dodopayments/dodopayments-php/compare/v1.54.0...v1.55.7)

### ⚠ BREAKING CHANGES

* expose services and service contracts
* use builders for RequestOptions
* rename errors to exceptions
* pagination field rename, and basic streaming docs
* **refactor:** namespacing cleanup
* **refactor:** clean up pagination, errors, as well as request methods

### Features

* **api:** added typescript sdk for migration and updated org info ([0ff81ce](https://github.com/dodopayments/dodopayments-php/commit/0ff81ce033753b457c0ce25ea9d20a618d7d45ec))
* **api:** manual updates ([ac111df](https://github.com/dodopayments/dodopayments-php/commit/ac111df2bdc40a1fcb33d81aa2678725b8f72a24))
* **api:** manual updates ([4899538](https://github.com/dodopayments/dodopayments-php/commit/4899538a3d81d6b576d21418e3140e374e09fcc5))
* **api:** manual updates ([314c164](https://github.com/dodopayments/dodopayments-php/commit/314c1646977563ce44c89c3502d38a0477ef9516))
* **api:** manual updates ([456cef4](https://github.com/dodopayments/dodopayments-php/commit/456cef4fb062a356d93eb5807367e01683fb3cfc))
* **api:** updated code for v1.49.0 ([2f11401](https://github.com/dodopayments/dodopayments-php/commit/2f11401933e80547455caaab6687edb6e9dfc0b0))
* **api:** updated example ([8e831fa](https://github.com/dodopayments/dodopayments-php/commit/8e831fa84b859f2842563b6f19ce7c4f80455cf9))
* **api:** updated openapi spec ([db4e970](https://github.com/dodopayments/dodopayments-php/commit/db4e970fc7b84c96fb0bc7fd5c38f2ad56043cb3))
* **api:** updated openapi spec to v1.51.0 and added checkout sessions ([e3747da](https://github.com/dodopayments/dodopayments-php/commit/e3747dad6edb7e44fb4bb7af764b1c404921202c))
* **api:** updated openapi spec to v1.52.4 ([a41b0fe](https://github.com/dodopayments/dodopayments-php/commit/a41b0fe16f41fc5c5ebf406a2d06174fcfac6f3f))
* **api:** updated openapi spec to v1.53.2 with customer credits. ([796225e](https://github.com/dodopayments/dodopayments-php/commit/796225e56a5db6eb969ffdb655dd33c3ca96d821))
* **api:** updated openapi spec to v1.55.0 ([16061fa](https://github.com/dodopayments/dodopayments-php/commit/16061fac230fcce64edfadfb738521cfc519f411))
* **api:** updates for openapi spec v1.55.7 ([870139f](https://github.com/dodopayments/dodopayments-php/commit/870139f0a910f9849f2b82fafa0c2b7b4018aaab))
* **client:** add raw methods ([33091a7](https://github.com/dodopayments/dodopayments-php/commit/33091a779da533a141ad8f378fbd2b71ce949676))
* **client:** add streaming ([9ac0aba](https://github.com/dodopayments/dodopayments-php/commit/9ac0aba4d3443a834880869d8833620fbf65148a))
* **client:** improve error handling ([bc41da0](https://github.com/dodopayments/dodopayments-php/commit/bc41da0a9cac5598bbf40d4e5225eaa364403299))
* **client:** support raw responses ([9445e26](https://github.com/dodopayments/dodopayments-php/commit/9445e26f77eabc089ff32fad5ff5c5e3968ac2e1))
* **client:** use named parameters in methods ([455b054](https://github.com/dodopayments/dodopayments-php/commit/455b054d3d70dc9e63c96ccb72fa69bfc1112603))
* **client:** use real enums ([84cfbd8](https://github.com/dodopayments/dodopayments-php/commit/84cfbd8617e941b58e4fe6a57ba8383641358368))
* **client:** use with for constructors ([298b248](https://github.com/dodopayments/dodopayments-php/commit/298b248aad82496df82b6be1366a58bf3ddbfb04))
* ensure `-&gt;toArray()` benefits from structural typing ([09d46b8](https://github.com/dodopayments/dodopayments-php/commit/09d46b8006ae333898d602d3551314a3f285f57d))
* expose services and service contracts ([a824cdf](https://github.com/dodopayments/dodopayments-php/commit/a824cdf7fa3aad21a5a20d9454ad0cd81b729d91))
* expose streams and pages in the public namespace ([2b3c319](https://github.com/dodopayments/dodopayments-php/commit/2b3c319d34939c8c870197d95accca3c11d8195d))
* pagination field rename, and basic streaming docs ([a2a6f1b](https://github.com/dodopayments/dodopayments-php/commit/a2a6f1b7a38295202e559b66cb3ffec405e113ce))
* **php:** differentiate null and omit ([bd40b01](https://github.com/dodopayments/dodopayments-php/commit/bd40b0199c46c4a0085181a00040b24e200f0d92))
* **php:** rename internal types ([459c841](https://github.com/dodopayments/dodopayments-php/commit/459c8412f2d84901fe371bec952f54898b58ce42))
* **refactor:** clean up pagination, errors, as well as request methods ([c4d84f9](https://github.com/dodopayments/dodopayments-php/commit/c4d84f924f3fab31d324829513b7601a329f40b7))
* **refactor:** namespacing cleanup ([9c4cbc0](https://github.com/dodopayments/dodopayments-php/commit/9c4cbc033c3299600823c891e8e622ecd5d79187))
* rename errors to exceptions ([9ba6a0e](https://github.com/dodopayments/dodopayments-php/commit/9ba6a0e8945f0ad8e9367b515ab472540ba7df01))
* updated openapi spec and added model and API functions for Usage Based Billing ([7f83f85](https://github.com/dodopayments/dodopayments-php/commit/7f83f85b8d7a8e381786bd1171ca61f409fb5a43))
* use builders for RequestOptions ([fc20ab0](https://github.com/dodopayments/dodopayments-php/commit/fc20ab00e8b98b0490993a8ad23f7ba96789ca95))


### Bug Fixes

* add create release workflow ([b435dcd](https://github.com/dodopayments/dodopayments-php/commit/b435dcddb6454bcd6c6c2a2efe764e15effc913d))
* basic pagination should work ([e861ff5](https://github.com/dodopayments/dodopayments-php/commit/e861ff5c57d5686fadf27c4c4c0150bd6915605d))
* **ci:** release doctor workflow ([30d6d13](https://github.com/dodopayments/dodopayments-php/commit/30d6d13eb75b72f56f123d4a634a0f51ecf4cf6e))
* **client:** elide null named parameters ([4722a21](https://github.com/dodopayments/dodopayments-php/commit/4722a212a8d023467a9bbd5948ef898d4677ec32))
* **client:** properly import fully qualified names ([4a85f31](https://github.com/dodopayments/dodopayments-php/commit/4a85f31b9d1c035dd546dc74fe37ef8646abdef8))
* inverted retry condition ([ea85f3a](https://github.com/dodopayments/dodopayments-php/commit/ea85f3a058088da90859897684c790c038e34da0))
* minor bugs ([a2284e7](https://github.com/dodopayments/dodopayments-php/commit/a2284e7de2a6db1b12d3c86c63c49798b1ec34c8))
* remove inaccurate `license` field in composer.json ([cc13acc](https://github.com/dodopayments/dodopayments-php/commit/cc13accc8b7aeb38b0e76ba2a3a44dd4b0543ff2))
* streaming internals ([742ac0b](https://github.com/dodopayments/dodopayments-php/commit/742ac0bd94684d65996d5ad00d0c64a7c9a55ac0))


### Chores

* add additional php doc tags ([89c8461](https://github.com/dodopayments/dodopayments-php/commit/89c8461cd6e6d592764ad10b1f0b928abd085c15))
* add license ([c31fe12](https://github.com/dodopayments/dodopayments-php/commit/c31fe12f4d29ebe2321f4327354909e39db24932))
* cleanup streaming ([c53640e](https://github.com/dodopayments/dodopayments-php/commit/c53640ede99269771aa284ca68ab12e22902b580))
* **docs:** improve pagination examples ([1836833](https://github.com/dodopayments/dodopayments-php/commit/18368339ab44782919675045adbf97cf0381113f))
* **doc:** small improvement to pagination example ([4ec91ce](https://github.com/dodopayments/dodopayments-php/commit/4ec91ce22358a0f8efd88595e5d4f8db91141e31))
* **docs:** update readme formatting ([feb03ec](https://github.com/dodopayments/dodopayments-php/commit/feb03ece509fbf69d5b56a0e30c4dc68575088ad))
* document parameter object usage ([288df51](https://github.com/dodopayments/dodopayments-php/commit/288df51f56bceeabc3903c12830cc338c4180d9b))
* fix lints in UnionOf ([8040a6a](https://github.com/dodopayments/dodopayments-php/commit/8040a6ad284727eac3771f3c3e6c266b6e3f315a))
* improve model annotations ([e5c64f3](https://github.com/dodopayments/dodopayments-php/commit/e5c64f38305e8752f2a6ebc4adc40326439053ae))
* **internal:** refactor base client internals ([6ad1efe](https://github.com/dodopayments/dodopayments-php/commit/6ad1efefe3ac1555b6fe1f013982caad37b578d1))
* **internal:** refactored internal codepaths ([b879dde](https://github.com/dodopayments/dodopayments-php/commit/b879dde06273b94698479af0f300473b3aa5850d))
* **internal:** remove unnecessary internal aliasing ([89ab0fc](https://github.com/dodopayments/dodopayments-php/commit/89ab0fcab6d665cc1f555127aaadcde1133cb031))
* **internal:** restructure some imports ([d76ca30](https://github.com/dodopayments/dodopayments-php/commit/d76ca305c759df586c4b706c61cda2585731ce77))
* intuitively order union types ([5a6063e](https://github.com/dodopayments/dodopayments-php/commit/5a6063e96f92a32e6abf8b19601fe483654d3492))
* make more targeted phpstan ignores ([9f42db5](https://github.com/dodopayments/dodopayments-php/commit/9f42db5ecc9c47601541a372a5d47619c5d9c7cd))
* readme improvements ([5092584](https://github.com/dodopayments/dodopayments-php/commit/5092584b131ff88387f9f762ef8afaa3773ae9aa))
* refactor methods ([b0608e2](https://github.com/dodopayments/dodopayments-php/commit/b0608e22d8d99e27e4b9fee5bd711c41f21f9a11))
* refactor request options ([8c00327](https://github.com/dodopayments/dodopayments-php/commit/8c00327b51f5a6bb4c2c1e489dbb4a8c9d1a39a1))
* **refactor:** simplify base page interface ([bf012fc](https://github.com/dodopayments/dodopayments-php/commit/bf012fcc469249513acce0b200eb0504cb4c5cde))
* remove `php-http/multipart-stream-builder` as a required dependency ([d85600e](https://github.com/dodopayments/dodopayments-php/commit/d85600eb507eebae8e0fe28765b43635a82eab2b))
* remove type aliases ([389c945](https://github.com/dodopayments/dodopayments-php/commit/389c9457e3d27f3252370ef72b7c43a40c96ef9e))
* simplify model initialization ([53b832b](https://github.com/dodopayments/dodopayments-php/commit/53b832be3e292bc0cf47eb2a1f64efad94f76cb9))
* sync repo ([3e3d0b8](https://github.com/dodopayments/dodopayments-php/commit/3e3d0b86e59bfeb53290771dae5d47ef910e112a))

## 1.54.0 (2025-10-16)

Full Changelog: [v1.53.5...v1.54.0](https://github.com/dodopayments/dodopayments-php/compare/v1.53.5...v1.54.0)

### Features

* **api:** updated openapi spec to v1.55.0 ([ceb3591](https://github.com/dodopayments/dodopayments-php/commit/ceb359179c077af674310e541a4e85f0b84aae5a))

## 1.53.5 (2025-10-11)

Full Changelog: [v1.53.4...v1.53.5](https://github.com/dodopayments/dodopayments-php/compare/v1.53.4...v1.53.5)

### Bug Fixes

* **ci:** release doctor workflow ([38adb51](https://github.com/dodopayments/dodopayments-php/commit/38adb512afd70a66931ba50ef4b5f4ad6a7389b5))
* **client:** properly import fully qualified names ([116eabc](https://github.com/dodopayments/dodopayments-php/commit/116eabc275a87671ced664912f23317a91b409a3))


### Chores

* add license ([dae8941](https://github.com/dodopayments/dodopayments-php/commit/dae89419bd244a1161f7cbad003cc8e3de0b1138))
* **internal:** restructure some imports ([4cd3db5](https://github.com/dodopayments/dodopayments-php/commit/4cd3db5713a25e2f64210190b613932a4ae223c6))
* refactor methods ([410b8fc](https://github.com/dodopayments/dodopayments-php/commit/410b8fc1441584ecf457bcc8b87493991ce3c9ce))

## 1.53.4 (2025-09-23)

Full Changelog: [v1.53.3...v1.53.4](https://github.com/dodopayments/dodopayments-php/compare/v1.53.3...v1.53.4)

### Chores

* **docs:** update readme formatting ([7c4f4aa](https://github.com/dodopayments/dodopayments-php/commit/7c4f4aad04da0c4f13629e548aadffc2690b152d))

## 1.53.3 (2025-09-13)

Full Changelog: [v1.53.2...v1.53.3](https://github.com/dodopayments/dodopayments-php/compare/v1.53.2...v1.53.3)

### Features

* **api:** added typescript sdk for migration and updated org info ([3348900](https://github.com/dodopayments/dodopayments-php/commit/334890023290025fee15fcaec7b633acb4aea6cc))

## 1.53.2 (2025-09-13)

Full Changelog: [v1.53.0...v1.53.2](https://github.com/dodopayments/dodopayments-php/compare/v1.53.0...v1.53.2)

### Features

* **api:** updated openapi spec to v1.53.2 with customer credits. ([4a3006e](https://github.com/dodopayments/dodopayments-php/commit/4a3006e606ee11aa5b5e7c54fa8858cd1604f8c9))

## 1.53.0 (2025-09-13)

Full Changelog: [v1.52.5...v1.53.0](https://github.com/dodopayments/dodopayments-php/compare/v1.52.5...v1.53.0)

### ⚠ BREAKING CHANGES

* expose services and service contracts

### Features

* **client:** add raw methods ([0e4dcfc](https://github.com/dodopayments/dodopayments-php/commit/0e4dcfc13cbeab22bc23a931f674f7ea04581528))
* **client:** support raw responses ([a5352d4](https://github.com/dodopayments/dodopayments-php/commit/a5352d45127f1eca414c90846ba469489578498b))
* **client:** use real enums ([c3d1d9e](https://github.com/dodopayments/dodopayments-php/commit/c3d1d9e49458ad2ae2e87955b5c2efa137abba0f))
* expose services and service contracts ([9ac2730](https://github.com/dodopayments/dodopayments-php/commit/9ac27304b1055ecbeda7938ea602de80debb2490))


### Chores

* cleanup streaming ([155866a](https://github.com/dodopayments/dodopayments-php/commit/155866a630fbc8ca54ea8ff28f93edb8350b061c))
* fix lints in UnionOf ([0993f23](https://github.com/dodopayments/dodopayments-php/commit/0993f2361c3fb7905692337a7f7ae452ad68dfab))
* make more targeted phpstan ignores ([bd27f66](https://github.com/dodopayments/dodopayments-php/commit/bd27f66fb44badb2014dac8d9a243eb47e4689bd))

## 1.52.5 (2025-09-04)

Full Changelog: [v1.52.4...v1.52.5](https://github.com/dodopayments/dodopayments-php/compare/v1.52.4...v1.52.5)

### Features

* **api:** updated openapi spec to v1.52.4 ([d346053](https://github.com/dodopayments/dodopayments-php/commit/d346053b03318b5ff7cf23a30a1e1d9381aa74d7))


### Chores

* document parameter object usage ([8e5584a](https://github.com/dodopayments/dodopayments-php/commit/8e5584a1fe172681646803f012ba2b43698b3bdc))

## 1.52.4 (2025-09-03)

Full Changelog: [v1.52.0...v1.52.4](https://github.com/dodopayments/dodopayments-php/compare/v1.52.0...v1.52.4)

### Features

* **api:** manual updates ([ee8f3d9](https://github.com/dodopayments/dodopayments-php/commit/ee8f3d91e5b05b22e96e40e31f0ef6ae9457634e))
* **api:** updated openapi spec ([d36ee09](https://github.com/dodopayments/dodopayments-php/commit/d36ee093461d2f1f891ae417b65b9cca2e3f3a75))
* updated openapi spec and added model and API functions for Usage Based Billing ([3957896](https://github.com/dodopayments/dodopayments-php/commit/39578962adb40f9d4c70a9f4d304a3b71e4810e1))


### Chores

* **internal:** refactor base client internals ([1fdf181](https://github.com/dodopayments/dodopayments-php/commit/1fdf181396d3863521a2671ee198b4e2dc2c6374))

## 1.52.0 (2025-08-31)

Full Changelog: [v1.51.2...v1.52.0](https://github.com/dodopayments/dodopayments-php/compare/v1.51.2...v1.52.0)

### ⚠ BREAKING CHANGES

* use builders for RequestOptions
* rename errors to exceptions
* pagination field rename, and basic streaming docs
* **refactor:** namespacing cleanup
* **refactor:** clean up pagination, errors, as well as request methods

### Features

* ensure `-&gt;toArray()` benefits from structural typing ([9fd7591](https://github.com/dodopayments/dodopayments-php/commit/9fd759110510d16e5b45ab38d1276c368f9e8ca9))
* expose streams and pages in the public namespace ([ca184e6](https://github.com/dodopayments/dodopayments-php/commit/ca184e6fe2f22155a7462459219d4f9823d14d57))
* pagination field rename, and basic streaming docs ([7c656ef](https://github.com/dodopayments/dodopayments-php/commit/7c656ef44f8259323d014ca53d362336c01537a7))
* **php:** differentiate null and omit ([c30b2a2](https://github.com/dodopayments/dodopayments-php/commit/c30b2a2d7f72c0e864fbb0c60be0d9dbd4bd7354))
* **refactor:** clean up pagination, errors, as well as request methods ([b5d156b](https://github.com/dodopayments/dodopayments-php/commit/b5d156b934b45e055d0acef9c3a20afc3b400e26))
* **refactor:** namespacing cleanup ([58301aa](https://github.com/dodopayments/dodopayments-php/commit/58301aac437fe7cfd00e158c37f26d47b5f62d96))
* rename errors to exceptions ([a86ba15](https://github.com/dodopayments/dodopayments-php/commit/a86ba15629a396bc6687eec392f240383d99254d))
* use builders for RequestOptions ([3efa4d8](https://github.com/dodopayments/dodopayments-php/commit/3efa4d8cdcdbd70194c0fcbc3b7ea35eccb23af5))


### Bug Fixes

* add create release workflow ([ce1f19d](https://github.com/dodopayments/dodopayments-php/commit/ce1f19d44b06a3517e8a4722c215035b2d671201))
* basic pagination should work ([7d0495e](https://github.com/dodopayments/dodopayments-php/commit/7d0495ef5db5038db60b9a31bce94706a264f74e))
* minor bugs ([7d39df1](https://github.com/dodopayments/dodopayments-php/commit/7d39df102ae3daf6ff5c66d795fd8d0c84fe9a26))
* remove inaccurate `license` field in composer.json ([3468353](https://github.com/dodopayments/dodopayments-php/commit/3468353ebce5ec9236aabf037f5bacc87c16847f))
* streaming internals ([6b92fef](https://github.com/dodopayments/dodopayments-php/commit/6b92fef752349de8d649d60deefbb265a78450b2))


### Chores

* add additional php doc tags ([7630e19](https://github.com/dodopayments/dodopayments-php/commit/7630e19c31d7091d30855b3f00069432f34d56d5))
* **docs:** improve pagination examples ([0d136a9](https://github.com/dodopayments/dodopayments-php/commit/0d136a96ded76df3ea6a6fe71f6b58f49ff883b8))
* **doc:** small improvement to pagination example ([c80cca7](https://github.com/dodopayments/dodopayments-php/commit/c80cca700b0a505a7b10efb986122cf2b1c526a1))
* **internal:** refactored internal codepaths ([9ed7c0e](https://github.com/dodopayments/dodopayments-php/commit/9ed7c0e4bc40d509e060018efa55b3192be61c1e))
* refactor request options ([5d8abaf](https://github.com/dodopayments/dodopayments-php/commit/5d8abaf9fcd49fb13af9dc2445cda8a49ac4c66b))
* **refactor:** simplify base page interface ([3bf4be5](https://github.com/dodopayments/dodopayments-php/commit/3bf4be5393c3e3a02eefacd53c6273b03c0cc4f3))
* remove `php-http/multipart-stream-builder` as a required dependency ([602e6f4](https://github.com/dodopayments/dodopayments-php/commit/602e6f4c0e91160e5ecf5c6f4501355dc8a8f82f))
* simplify model initialization ([d69f077](https://github.com/dodopayments/dodopayments-php/commit/d69f077179e856749473d88ed349b7195a288368))

## 1.51.2 (2025-08-24)

Full Changelog: [v1.51.1...v1.51.2](https://github.com/dodopayments/dodopayments-php/compare/v1.51.1...v1.51.2)

### Chores

* improve model annotations ([a351dd4](https://github.com/dodopayments/dodopayments-php/commit/a351dd4d5fa68c4a58b48c344d43f5c0e4a611d5))

## 1.51.1 (2025-08-23)

Full Changelog: [v1.51.0...v1.51.1](https://github.com/dodopayments/dodopayments-php/compare/v1.51.0...v1.51.1)

### Chores

* remove type aliases ([05256ab](https://github.com/dodopayments/dodopayments-php/commit/05256abfaee0e4669d92c0ac9f5ef558c3c5923d))

## 1.51.0 (2025-08-22)

Full Changelog: [v1.50.1...v1.51.0](https://github.com/dodopayments/dodopayments-php/compare/v1.50.1...v1.51.0)

### Features

* **api:** updated example ([6ae6c1f](https://github.com/dodopayments/dodopayments-php/commit/6ae6c1f00cd8bff4894c11aca96530bfecc4fec2))
* **api:** updated openapi spec to v1.51.0 and added checkout sessions ([b558561](https://github.com/dodopayments/dodopayments-php/commit/b5585611d87014131550619f3132ce2e1ac20df7))

## 1.50.1 (2025-08-21)

Full Changelog: [v1.50.0...v1.50.1](https://github.com/dodopayments/dodopayments-php/compare/v1.50.0...v1.50.1)

### Features

* **client:** add streaming ([88c4cfc](https://github.com/dodopayments/dodopayments-php/commit/88c4cfc93111ed59f1b14cd63ccd9633e794db88))
* **client:** improve error handling ([517d392](https://github.com/dodopayments/dodopayments-php/commit/517d3921fca8921dba641bfed933b4b0b9a47109))
* **client:** use named parameters in methods ([17793c2](https://github.com/dodopayments/dodopayments-php/commit/17793c2690b5b57dc2254bd7cc01ad4ffca0ccfc))
* **php:** rename internal types ([bb0a969](https://github.com/dodopayments/dodopayments-php/commit/bb0a969990ee5729920dd185b7f0f644a9928dc2))


### Bug Fixes

* **client:** elide null named parameters ([d11f74e](https://github.com/dodopayments/dodopayments-php/commit/d11f74e0c353f942e12690d7a3c13cdeba917aea))


### Chores

* intuitively order union types ([c5deaae](https://github.com/dodopayments/dodopayments-php/commit/c5deaae1de00a2b8718e033342ae7fea3e7a0d8c))
* readme improvements ([9449090](https://github.com/dodopayments/dodopayments-php/commit/944909087c9359a2502c7468d23204b283f1bd48))

## 1.50.0 (2025-08-19)

Full Changelog: [v1.49.0...v1.50.0](https://github.com/dodopayments/dodopayments-php/compare/v1.49.0...v1.50.0)

### Features

* **api:** manual updates ([b67b956](https://github.com/dodopayments/dodopayments-php/commit/b67b9561ffee0daa8c0597b638f0a0aa74cfda9f))
* **api:** manual updates ([0ba6c67](https://github.com/dodopayments/dodopayments-php/commit/0ba6c677a0af25cad05ca8fe91f376a840ff5e26))
* **api:** manual updates ([50176b0](https://github.com/dodopayments/dodopayments-php/commit/50176b0c2f2036d63889fc312cad5d077bb8fc52))
* **client:** use with for constructors ([570e8ed](https://github.com/dodopayments/dodopayments-php/commit/570e8ed9a99c40abcdcf0bb75c260b74b132da24))


### Chores

* **internal:** remove unnecessary internal aliasing ([e2a183a](https://github.com/dodopayments/dodopayments-php/commit/e2a183a5f65a03e7bbe2ebf5c82c5c22b4547ad6))

## 1.49.0 (2025-08-13)

Full Changelog: [v1.47.1...v1.49.0](https://github.com/dodopayments/dodopayments-php/compare/v1.47.1...v1.49.0)

### Features

* **api:** updated code for v1.49.0 ([0b3adc3](https://github.com/dodopayments/dodopayments-php/commit/0b3adc3443e4ea27705c816f29020834bad0a3d0))

## 1.47.1 (2025-08-13)

Full Changelog: [v0.0.1...v1.47.1](https://github.com/dodopayments/dodopayments-php/compare/v0.0.1...v1.47.1)

### Chores

* sync repo ([39a3de0](https://github.com/dodopayments/dodopayments-php/commit/39a3de0b795b75eecf9c7dc0dbfa3e55fd9ed7bc))
